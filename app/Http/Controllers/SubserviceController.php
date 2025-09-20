<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Subservice;
use App\Models\SubservicePrice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SubserviceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::orderBy('name_fr')->get(['id','slug','name_fr']);
        $q = Subservice::query()->with('service:id,slug,name_fr')->latest();

        if ($request->filled('service_id')) {
            $q->where('service_id', $request->service_id);
        }

        $subservices = $q->paginate(12);
        return view('subservices.index', compact('subservices','services'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $service = Service::findOrFail($data['service_id']);
            $data['service_slug'] = $service->slug;
            if (empty($data['slug'])) $data['slug'] = Str::slug($data['name_fr']);

            // fichiers
            if ($request->hasFile('cover_image')) {
                $data['cover_image'] = $request->file('cover_image')->store('subservices/covers','public');
            }
            if ($request->hasFile('video_file')) {
                $data['video_file'] = $request->file('video_file')->store('subservices/videos','public');
            }
            if ($request->hasFile('gallery')) {
                $paths = [];
                foreach ($request->file('gallery') as $file) {
                    $paths[] = $file->store('subservices/gallery','public');
                }
                $data['gallery'] = $paths;
            }

            $data['is_active'] = $request->boolean('is_active');

            $s = Subservice::create($data);
            $this->syncPrices($s, $request);
        });

        return back()->with('ok','Sous-service créé.');
    }

    public function update(Request $request, Subservice $subservice)
    {
        $data = $this->validated($request, $subservice->id);

        DB::transaction(function () use ($request, $data, $subservice) {
            $service = Service::findOrFail($data['service_id']);
            $data['service_slug'] = $service->slug;
            if (empty($data['slug'])) $data['slug'] = $subservice->slug ?? Str::slug($data['name_fr']);

            // cover
            if ($request->hasFile('cover_image')) {
                if ($subservice->cover_image) Storage::disk('public')->delete($subservice->cover_image);
                $data['cover_image'] = $request->file('cover_image')->store('subservices/covers','public');
            }
            // video file
            if ($request->hasFile('video_file')) {
                if ($subservice->video_file) Storage::disk('public')->delete($subservice->video_file);
                $data['video_file'] = $request->file('video_file')->store('subservices/videos','public');
            }
            // galerie (on ajoute aux existantes)
            if ($request->hasFile('gallery')) {
                $paths = $subservice->gallery ?? [];
                foreach ($request->file('gallery') as $file) {
                    $paths[] = $file->store('subservices/gallery','public');
                }
                $data['gallery'] = $paths;
            }

            $data['is_active'] = $request->boolean('is_active');

            $subservice->update($data);
            $this->syncPrices($subservice, $request); // on écrase et recrée
        });

        return back()->with('ok','Sous-service mis à jour.');
    }

    public function destroy(Subservice $subservice)
    {
        // nettoyage fichiers
        if ($subservice->cover_image) Storage::disk('public')->delete($subservice->cover_image);
        if ($subservice->video_file) Storage::disk('public')->delete($subservice->video_file);
        if ($subservice->gallery) {
            foreach ($subservice->gallery as $p) Storage::disk('public')->delete($p);
        }

        $subservice->delete(); // la FK supprime subservice_prices automatiquement
        return back()->with('ok','Sous-service supprimé.');
    }

    private function validated(Request $request, ?int $id=null): array
    {
        // 1) Construire un slug à partir de l’input (slug ou name_fr)
        $raw = $request->input('slug') ?: $request->input('name_fr');
        if ($raw) {
            // Remplacer les espaces par des tirets
            $slug = preg_replace('/\s+/u', '-', trim($raw));
            // Garder lettres/chiffres/_/-
            $slug = preg_replace('/[^-\p{L}\p{N}_]+/u', '', $slug);
            // Minuscule
            $slug = mb_strtolower($slug, 'UTF-8');
            // Injecter dans la request
            $request->merge(['slug' => $slug]);
        }

        // 2) Valider (plus besoin de alpha_dash ici)
        return $request->validate([
            'service_id'           => ['required','exists:services,id'],
            'slug'                 => ['nullable','max:120', Rule::unique('subservices','slug')->ignore($id)],
            'name_fr'              => ['required','string','max:180'],
            'name_ar'              => ['nullable','string','max:180'],
            'short_description_fr' => ['nullable','string'],
            'short_description_ar' => ['nullable','string'],
            'full_description_fr'  => ['nullable','string'],
            'full_description_ar'  => ['nullable','string'],
            'duration_minutes'     => ['nullable','integer','min:1','max:1440'],
            'total_likes'          => ['nullable','integer','min:0'],
            'video_url'            => ['nullable','url'],
            'is_active'            => ['nullable','boolean'],

            'cover_image'          => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'gallery.*'            => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'video_file'           => ['nullable','mimetypes:video/mp4,video/webm,video/ogg','max:102400'],

            'price_label_fr.*'     => ['nullable','string','max:180'],
            'price_label_ar.*'     => ['nullable','string','max:180'],
            'price_amount.*'       => ['nullable','numeric','min:0'],
            'price_currency.*'     => ['nullable','string','size:3'],
        ]);
    }


    private function syncPrices(Subservice $s, Request $request): void
    {
        $s->prices()->delete();

        $labelsFr = $request->input('price_label_fr', []);
        $labelsAr = $request->input('price_label_ar', []);
        $amounts  = $request->input('price_amount', []);
        $currs    = $request->input('price_currency', []);

        foreach ($labelsFr as $i => $labelFr) {
            $labelFr = trim((string)$labelFr);
            $amount  = $amounts[$i] ?? null;
            if (!$labelFr && $amount === null) continue;

            SubservicePrice::create([
                'subservice_id' => $s->id,
                'label_fr'      => $labelFr,
                'label_ar'      => $labelsAr[$i] ?? null,
                'amount_cents'  => isset($amount) ? (int) round(((float)$amount) * 100) : 0,
                'currency'      => ($currs[$i] ?? 'MAD') ?: 'MAD',
                'sort'          => $i + 1,
            ]);
        }
    }
    // app/Http/Controllers/SubserviceController.php


}
