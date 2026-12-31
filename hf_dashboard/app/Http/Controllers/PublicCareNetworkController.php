<?php

namespace App\Http\Controllers;

use App\Models\CareNetworkUnit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Public, read-only Care Network feed for the hforg.in website.
 *
 * Powers the homepage "HF Care Network" highlighted section and the
 * /care-network directory page. Only active units are exposed; phone
 * numbers are included only when the unit opted in (show_phone).
 * Response is cached briefly and busted by the admin panel on change.
 */
class PublicCareNetworkController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cacheKey = 'care_network_public_v1';

        $payload = cache()->remember($cacheKey, 300, function () {
            $units = CareNetworkUnit::active()
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            $mapped = $units->map(function (CareNetworkUnit $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'type' => $u->type,
                    'typeLabel' => $u->type_label,
                    'district' => $u->district,
                    'area' => $u->area,
                    'address' => $u->address,
                    'phone' => $u->show_phone ? $u->phone : null,
                    'phoneAlt' => $u->show_phone ? $u->phone_alt : null,
                    'showPhone' => (bool) $u->show_phone,
                    'image' => $u->image_url,
                    'description' => $u->description,
                    'benefits' => $u->benefits,
                    'featured' => (bool) $u->is_featured,
                ];
            });

            $featured = $mapped->where('featured', true)->values();

            return [
                'total' => $mapped->count(),
                'featured' => $featured,
                'units' => $mapped->values(),
                'districts' => $mapped->pluck('district')->filter()->unique()->sort()->values(),
                'fetchedAt' => now()->toIso8601String(),
            ];
        });

        return response()->json($payload)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Cache-Control', 'public, max-age=300');
    }
}
