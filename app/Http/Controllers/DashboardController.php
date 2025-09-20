<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'reviews_approved' => Review::where('status','approved')->count(),
            'reviews_pending'  => Review::where('status','pending')->count(),
            'avg_rating_global'=> Review::where('status','approved')->avg('rating') ?? 0,
        ];
        $latest = Review::with(['service','user'])->latest()->take(8)->get();

        return view('dashboard.index', compact('stats','latest'));
    }
}
