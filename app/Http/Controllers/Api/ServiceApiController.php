<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceApiController extends Controller
{
    public function index(Request $request)
    {
        $q = Service::query()->where('is_active', true)
            ->select('id','slug','name_fr','name_ar','description_fr','description_ar','icon','cover_image')
            ->latest();

        // filtres simples
        if ($s = $request->query('search')) {
            $q->where(function($w) use ($s){
                $w->where('name_fr','like',"%$s%")
                  ->orWhere('name_ar','like',"%$s%");
            });
        }

        return response()->json([
            'data' => $q->paginate(12),
        ]);
    }

    public function show(Service $service)
    {
        // si tu veux le détail complet (galerie + vidéo)
        return response()->json([
            'data' => $service,
        ]);
    }
}
