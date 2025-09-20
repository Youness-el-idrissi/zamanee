<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Services\ReviewStatsService;

class ReviewController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'service_id' => ['required','exists:services,id'],
            'rating'     => ['required','integer','between:1,5'],
            'title'      => ['nullable','string','max:140'],
            'body'       => ['nullable','string','max:5000'],
            'photos.*'   => ['nullable','image','max:2048'],
        ]);

        $service = Service::findOrFail($data['service_id']);

        $photos = [];
        if ($r->hasFile('photos')) {
            foreach ($r->file('photos') as $file) {
                $photos[] = $file->store('reviews','public');
            }
        }

        $review = Review::create([
            'service_id' => $service->id,
            'user_id'    => $r->user()->id,
            'rating'     => $data['rating'],
            'title'      => $data['title'] ?? null,
            'body'       => $data['body'] ?? null,
            'photos'     => $photos ?: null,
            'status'     => config('reviews.auto_approve') ? 'approved' : 'pending',
        ]);

        if ($review->status === 'approved') {
            ReviewStatsService::recompute($service->id);
        }

        return back()->with('ok', $review->status === 'approved'
            ? 'Avis publié.'
            : 'Avis soumis et en attente de validation.');
    }

    public function update(Request $r, Review $review)
    {
        $this->authorize('update', $review);

        $data = $r->validate([
            'rating'   => ['required','integer','between:1,5'],
            'title'    => ['nullable','string','max:140'],
            'body'     => ['nullable','string','max:5000'],
            'photos.*' => ['nullable','image','max:2048'],
        ]);

        $photos = $review->photos ?? [];
        if ($r->hasFile('photos')) {
            foreach ($r->file('photos') as $file) {
                $photos[] = $file->store('reviews','public');
            }
        }

        $review->update([
            'rating' => $data['rating'],
            'title'  => $data['title'] ?? null,
            'body'   => $data['body'] ?? null,
            'photos' => $photos ?: null,
            'status' => ($review->status === 'approved' && !config('reviews.edit_keep_approved'))
                        ? 'pending' : $review->status,
        ]);

        if ($review->status === 'approved') {
            ReviewStatsService::recompute($review->service_id);
        }

        return back()->with('ok','Avis mis à jour.');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);
        $serviceId = $review->service_id;
        $review->delete();
        ReviewStatsService::recompute($serviceId);
        return back()->with('ok','Avis supprimé.');
    }
}
