<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /** Liste */
    public function index()
    {
        $services = Service::latest()->paginate(12);
        return view('services.index', compact('services'));
    }

    /** (non utilisé: on passe par la modale) */
    public function create() {}

    /** Créer */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        // slug auto si vide
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name_fr']);
        }

        // upload cover
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('services/covers', 'public');
        }

        // upload vidéo fichier (optionnel)
        if ($request->hasFile('video_file')) {
            $data['video_file'] = $request->file('video_file')->store('services/videos', 'public');
        }

        // galerie multiple
        if ($request->hasFile('gallery')) {
            $paths = [];
            foreach ($request->file('gallery') as $file) {
                $paths[] = $file->store('services/gallery', 'public');
            }
            $data['gallery'] = $paths;
        }

        // checkbox
        $data['is_active'] = $request->boolean('is_active');

        Service::create($data);

        return redirect()->route('services.index')->with('ok', 'Service créé avec succès.');
    }

    /** (non utilisé: on passe par la modale) */
    public function edit(Service $service) {}

    /** Mettre à jour */
    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $service->id);

        if (empty($data['slug'])) {
            $data['slug'] = $service->slug ?? Str::slug($data['name_fr']);
        }

        // cover
        if ($request->hasFile('cover_image')) {
            if ($service->cover_image) Storage::disk('public')->delete($service->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('services/covers', 'public');
        }

        // vidéo
        if ($request->hasFile('video_file')) {
            if ($service->video_file) Storage::disk('public')->delete($service->video_file);
            $data['video_file'] = $request->file('video_file')->store('services/videos', 'public');
        }

        // galerie (on ajoute aux existantes)
        if ($request->hasFile('gallery')) {
            $paths = $service->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                $paths[] = $file->store('services/gallery', 'public');
            }
            $data['gallery'] = $paths;
        }

        $data['is_active'] = $request->boolean('is_active');

        $service->update($data);

        return redirect()->route('services.index')->with('ok', 'Service mis à jour.');
    }

    /** Supprimer */
    public function destroy(Service $service)
    {
        // nettoyage fichiers
        if ($service->cover_image) Storage::disk('public')->delete($service->cover_image);
        if ($service->video_file) Storage::disk('public')->delete($service->video_file);
        if ($service->gallery) {
            foreach ($service->gallery as $p) {
                Storage::disk('public')->delete($p);
            }
        }

        $service->delete();

        return back()->with('ok', 'Service supprimé.');
    }

    /** Validation partagée */
    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'slug'            => [
                'nullable','alpha_dash','max:120',
                Rule::unique('services','slug')->ignore($id)
            ],
            'name_fr'         => ['required','string','max:180'],
            'name_ar'         => ['nullable','string','max:180'],
            'description_fr'  => ['nullable','string'],
            'description_ar'  => ['nullable','string'],
            'icon'            => ['nullable','string','max:80'],
            'video_url'       => ['nullable','url'],
            'is_active'       => ['nullable','boolean'],

            'cover_image'     => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'video_file'      => ['nullable','mimetypes:video/mp4,video/webm,video/ogg','max:102400'], // 100 MB
            'gallery.*'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);
    }
}
