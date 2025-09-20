<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Services\ReviewStatsService;   // <-- ajoute ça
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $r)
    {
        $status = $r->get('status');
        $q = Review::with(['service','user'])->latest();
        if (in_array($status, ['pending','approved','rejected'])) {
            $q->where('status', $status);
        }
        $reviews = $q->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        ReviewStatsService::recompute($review->service_id);   // <-- plus d’appel privé
        return back()->with('ok', 'Avis approuvé.');
    }

    public function reject(Review $review)
    {
        $review->update(['status' => 'rejected']);
        ReviewStatsService::recompute($review->service_id);
        return back()->with('ok', 'Avis rejeté.');
    }

    public function destroy(Review $review)
    {
        $sid = $review->service_id;
        $review->delete();
        ReviewStatsService::recompute($sid);
        return back()->with('ok', 'Avis supprimé.');
    }
}
