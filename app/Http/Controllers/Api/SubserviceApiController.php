<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subservice;

class SubserviceApiController extends Controller
{
    public function show(string $slug)
    {
        $s = Subservice::with([
                'service:id,slug,name_fr',
                'prices'    => fn($q) => $q->orderBy('sort'),
                'media'     => fn($q) => $q->orderBy('sort'),
                'eduVideos' => fn($q) => $q->orderBy('sort'),
            ])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Helpers pour URLs fichiers
        $img = fn($p) => $p ? asset('storage/'.$p) : null;
        $mapGallery = fn($arr) => is_array($arr) ? array_map(fn($p)=>asset('storage/'.$p), $arr) : [];

        return response()->json([
            'id'                => $s->id,
            'slug'              => $s->slug,
            'name_fr'           => $s->name_fr,
            'name_ar'           => $s->name_ar,
            'short_description_fr' => $s->short_description_fr,
            'short_description_ar' => $s->short_description_ar,
            'full_description_fr'  => $s->full_description_fr,
            'full_description_ar'  => $s->full_description_ar,
            'duration_minutes'  => $s->duration_minutes,
            'cover_image'       => $img($s->cover_image),
            'gallery'           => $mapGallery($s->gallery),
            'video_url'         => $s->video_url,
            'video_file'        => $img($s->video_file),
            'service' => [
                'id'      => $s->service_id,
                'slug'    => $s->service?->slug,
                'name_fr' => $s->service?->name_fr,
            ],
            // ⚠️ ton front attend peut-être "price" décimal : on expose les deux
            'prices' => $s->prices->map(fn($p) => [
                'id'           => $p->id,
                'label_fr'     => $p->label_fr,
                'label_ar'     => $p->label_ar,
                'amount_cents' => $p->amount_cents,
                'price'        => $p->amount_cents / 100, // pour l’affichage
                'currency'     => $p->currency,
                'sort'         => $p->sort,
                'is_active'    => (bool)($p->is_active ?? true),
            ])->values(),
            'media' => $s->media->map(fn($m) => [
                'id'    => $m->id,
                'type'  => $m->type ?? 'image',
                'url'   => $img($m->path ?? null),
                'title' => $m->title ?? null,
                'sort'  => $m->sort ?? 0,
            ])->values(),
            'edu_videos' => $s->eduVideos->map(fn($v) => [
                'id'    => $v->id,
                'title' => $v->title ?? null,
                'url'   => $v->url ?? null,
                'sort'  => $v->sort ?? 0,
            ])->values(),
        ]);
    }
}
