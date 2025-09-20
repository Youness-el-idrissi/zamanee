<?php
// app/Http/Controllers/Api/ReviewApiController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Services\ReviewStatsService;

class ReviewApiController extends Controller
{
    public function list(Request $r, string $slug)
    {
        $service = Service::where('slug',$slug)->firstOrFail();
        $reviews = Review::with('user')
            ->where('service_id',$service->id)
            ->where('status','approved')
            ->latest()
            ->paginate($r->get('per_page', 10));

        return response()->json([
            'service' => [
                'id' => $service->id,
                'slug' => $service->slug,
                'name_fr' => $service->name_fr,
                'avg_rating' => $service->avg_rating,
                'reviews_count' => $service->reviews_count,
            ],
            'data' => $reviews->through(function ($rev) {
                return [
                    'id' => $rev->id,
                    'rating' => $rev->rating,
                    'title' => $rev->title,
                    'body' => $rev->body,
                    'photos' => $rev->photos,
                    'author' => $rev->user?->name ?? 'Utilisateur',
                    'created_at' => $rev->created_at->toIso8601String(),
                ];
            }),
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'last_page' => $reviews->lastPage(),
                'total' => $reviews->total(),
            ]
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'service_id' => ['required','exists:services,id'],
            'rating'     => ['required','integer','between:1,5'],
            'title'      => ['nullable','string','max:140'],
            'body'       => ['nullable','string','max:5000'],
        ]);

        $review = Review::create([
            'service_id' => $data['service_id'],
            'user_id'    => $r->user()->id,
            'rating'     => $data['rating'],
            'title'      => $data['title'] ?? null,
            'body'       => $data['body'] ?? null,
            'status'     => config('reviews.auto_approve') ? 'approved' : 'pending',
        ]);

        if ($review->status === 'approved') {
            ReviewStatsService::recompute($review->service_id);
        }

        return response()->json(['ok'=>true,'status'=>$review->status], 201);
    }
}
