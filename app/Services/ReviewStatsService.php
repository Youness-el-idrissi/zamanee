<?php
// app/Services/ReviewStatsService.php
namespace App\Services;

use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ReviewStatsService
{
    public static function recompute(int $serviceId): void
    {
        $agg = Review::where('service_id', $serviceId)
            ->where('status', 'approved')
            ->selectRaw('COUNT(*) as c, AVG(rating) as a')
            ->first();

        DB::table('services')->where('id', $serviceId)->update([
            'reviews_count' => (int)($agg->c ?? 0),
            'avg_rating'    => round($agg->a ?? 0, 2),
            'updated_at'    => now(),
        ]);
    }
}
