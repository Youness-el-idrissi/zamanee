<?php
// app/Http/Controllers/Api/CatalogController.php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Subservice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;        // <-- AJOUTER
use App\Models\Review;                 // <-- AJOUTER



class CatalogController extends Controller
{
    private function urlOrNull($path)
    {
        if (!$path) return null;
        if (preg_match('/^https?:\/\//i', $path)) {
            return $path; // YouTube ou URL absolue
        }
        // enlève un éventuel "storage/" en tête puis génère l’URL publique
        $path = ltrim(preg_replace('#^storage/#', '', $path), '/');
        return url(\Storage::url($path)); // -> http://127.0.0.1:8000/storage/...
    }

    // helper to i18n field pair
    private function i18n($fr, $ar) { return ['fr' => $fr, 'ar' => $ar]; }
    // private function urlOrNull($path) { return $path ? Storage::url($path) : null; }

    public function services(Request $r)
    {
        // charge la relation sans restreindre les colonnes
        $services = Service::with('subservices')
            ->where('is_active', true)
            ->orderBy('name_fr')
            ->get();

        $out = $services->map(function ($s) {
            return [
                'id'               => $s->id,
                'slug'             => $s->slug,
                'name_i18n'        => ['fr' => $s->name_fr, 'ar' => $s->name_ar],
                'description_i18n' => ['fr' => $s->description_fr, 'ar' => $s->description_ar],
                'icon'             => $s->icon,
                'subservice_count' => $s->subservices ? $s->subservices->count() : 0,
            ];
        });

        return response()->json($out);
    }

    public function serviceBySlug($slug)
{
    $s = Service::where('slug',$slug)
        ->with(['subservices' => function($q){
            $q->where('is_active', true)->orderBy('name_fr');
        }])->first();

    if (!$s) return response()->json(null);

    $section = [
        'id' => (int)($s->id * 100 + 1),
        'service_id' => $s->id,
        'name_i18n' => $this->i18n('Nos Rituels', 'طقوسنا'),
        'subservices' => $s->subservices->map(function ($ss) {
            $raw = $ss->video_url ?: $ss->video_file;   // YouTube ou fichier local

            $thumb = $this->urlOrNull($ss->cover_image);
            return [
                'id' => $ss->id,
                'service_id' => $ss->service_id,
                'service_slug' => optional($ss->service)->slug,
                'slug' => $ss->slug,
                'name_i18n' => $this->i18n($ss->name_fr, $ss->name_ar),
                'short_description_i18n' => $this->i18n($ss->short_description_fr, $ss->short_description_ar),
                'full_description_i18n' => $this->i18n($ss->full_description_fr, $ss->full_description_ar),
                'duration_minutes' => $ss->duration_minutes,
                'video_url' => $this->urlOrNull($raw),
                'total_likes' => $ss->total_likes,
                'thumbnail_url' => $thumb,
                'thumbnailUrl'  => $thumb,
            ];
        })->values(),
    ];

    $out = [
        'id'               => $s->id,
        'slug'             => $s->slug,
        'name_i18n'        => $this->i18n($s->name_fr, $s->name_ar),
        'description_i18n' => $this->i18n($s->description_fr, $s->description_ar),
        'icon'             => $s->icon,

        // ✅ vidéo au niveau du service (ce que tu saisis dans le back-office)
        'video_url'        => $this->urlOrNull($s->video_url),

        'sections'         => [$section],
    ];

    return response()->json($out);
}


    public function subserviceBySlug($slug)
    {
        $ss = Subservice::with(['service','prices' => fn($q) => $q->orderBy('sort'), 'media' => fn($q) => $q->orderBy('sort')])
            ->where('slug',$slug)->first();

        if (!$ss) return response()->json(null);

        // 1) À partir de la colonne JSON "gallery" (array de chemins)
        $fromGallery = [];
        if (is_array($ss->gallery) && count($ss->gallery)) {
            $fromGallery = collect($ss->gallery)->map(function ($p, $i) {
                return [
                    'id'         => $i + 1,
                    'url'        => $this->urlOrNull($p), // => http://127.0.0.1:8000/storage/...
                    'title_i18n' => $this->i18n(null, null),
                ];
            })->values()->all();
        }

        // 2) Ou via la relation SubserviceMedia (url OU path)
        $fromRelation = $ss->media->map(function ($m) {
            $candidate = $m->url ?: ($m->path ? 'storage/'.$m->path : null);
            return [
                'id'         => $m->id,
                'url'        => $this->urlOrNull($candidate),
                'title_i18n' => $this->i18n($m->title_fr, $m->title_ar),
            ];
        })->values()->all();

        $detail = [
            'id'                 => $ss->id,
            'service_id'         => $ss->service_id,
            'service_slug'       => optional($ss->service)->slug,
            'slug'               => $ss->slug,
            'name_i18n'          => $this->i18n($ss->name_fr, $ss->name_ar),
            'short_description_i18n' => $this->i18n($ss->short_description_fr, $ss->short_description_ar),
            'full_description_i18n'  => $this->i18n($ss->full_description_fr,  $ss->full_description_ar),
            'duration_minutes'   => $ss->duration_minutes,
            'video_url'          => $ss->video_url,
            'total_likes'        => $ss->total_likes,

            'thumbnail_url'      => $this->urlOrNull($ss->cover_image),

            'prices' => $ss->prices->map(fn($p)=>[
                'id'           => $p->id,
                'label_i18n'   => $this->i18n($p->label_fr, $p->label_ar),
                'amount_cents' => $p->amount_cents,
                'currency'     => $p->currency,
            ])->values(),

            // ✅ remplis la galerie
            'media' => array_values(array_filter([...$fromGallery, ...$fromRelation], fn($m) => !empty($m['url']))),

            'reviews' => [],
            'educational_videos' => [],
        ];

        return response()->json($detail);
    }

    public function submitFeedback(Request $request)
    {
        $data = $request->validate([
            'subserviceIds'   => ['required','array','min:1'],
            'subserviceIds.*' => ['integer', Rule::exists('subservices','id')], // <-- Rule importée
            'firstName'       => ['required','string','max:120'],
            'lastName'        => ['required','string','max:120'],
            'phone'           => ['required','string','max:40','regex:/^\+?[0-9\s\-\(\)]{7,}$/'],
            'rating'          => ['required','integer','min:1','max:5'],
            'comment'         => ['nullable','string','max:5000'],
        ]);

        $subs = Subservice::whereIn('id', $data['subserviceIds'])->with('service:id')->get();

        $serviceId = null;
        if ($subs->isNotEmpty()) {
            $serviceIds = $subs->pluck('service_id')->unique();
            if ($serviceIds->count() === 1) {
                $serviceId = $serviceIds->first();
            }
        }

        $review = Review::create([
            'service_id' => $serviceId,
            'user_id'    => auth()->id(), // peut être null (migration applique nullable)
            'rating'     => $data['rating'],
            'title'      => null,
            'body'       => $data['comment'] ?? null,
            'photos'     => null,
            'status'     => 'pending',
            'first_name' => $data['firstName'],
            'last_name'  => $data['lastName'],
            'phone'      => $data['phone'],
        ]);

        $review->subservices()->sync($data['subserviceIds']);

        return response()->json([
            'message'   => 'Feedback received',
            'reviewId'  => $review->id,
            'status'    => $review->status,
        ], 201);
    }
}
