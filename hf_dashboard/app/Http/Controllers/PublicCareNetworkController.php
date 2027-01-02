<?php

namespace App\Http\Controllers;

use App\Models\CareNetworkLead;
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
                ->with(['activeDoctors'])
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            $mapped = $units->map(function (CareNetworkUnit $u) {
                $doctors = $u->activeDoctors->map(function ($d) {
                    return [
                        'id' => $d->id,
                        'name' => $d->name,
                        'specialty' => $d->specialty,
                        'qualification' => $d->qualification,
                        'designation' => $d->designation,
                        'opdTimings' => $d->opd_timings,
                        'regNo' => $d->reg_no,
                        'phone' => $d->phone,
                        'photo' => $d->photo_url,
                    ];
                })->values();

                return [
                    'id' => $u->id,
                    'slug' => $u->slug,
                    'name' => $u->name,
                    'type' => $u->type,
                    'typeLabel' => $u->type_label,
                    'district' => $u->district,
                    'area' => $u->area,
                    'address' => $u->address,
                    'phone' => $u->show_phone ? $u->phone : null,
                    'phoneAlt' => $u->show_phone ? $u->phone_alt : null,
                    'whatsapp' => $u->show_phone ? $u->whatsapp : null,
                    'showPhone' => (bool) $u->show_phone,
                    'image' => $u->image_url,
                    'logo' => $u->logo_url,
                    'description' => $u->description,
                    'benefits' => $u->benefits,
                    'concession' => $u->concession,
                    'specialties' => $u->specialties ?? [],
                    'facilities' => $u->facilities ?? [],
                    'doctors' => $doctors,
                    'doctorsCount' => $doctors->count(),
                    'timings' => $u->timings,
                    'isEmergency24x7' => (bool) $u->is_emergency_24x7,
                    'website' => $u->website,
                    'mapsUrl' => $u->maps_url,
                    'latitude' => $u->latitude,
                    'longitude' => $u->longitude,
                    'empanelledSince' => $u->empanelled_since?->format('Y-m-d'),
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
            ->header('Vary', 'Origin')
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Public "Become a Care Partner" empanelment request.
     *
     * Submitted from hforg.in as application/x-www-form-urlencoded so browsers
     * do not require a CORS preflight. Creates a lead in the dashboard inbox;
     * an admin reviews it and converts it into a live Care Network unit.
     */
    public function storeLead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:150',
            'contact_person' => 'nullable|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'type' => 'required|in:hospital,nursing_home,diagnostic,pharmacy',
            'district' => 'nullable|string|max:80',
            'area' => 'nullable|string|max:120',
            'message' => 'nullable|string|max:1000',
        ]);

        $validated['ip_address'] = $request->ip();
        $lead = CareNetworkLead::create($validated);

        return response()->json([
            'ok' => true,
            'id' => $lead->id,
            'message' => 'Thank you! Your empanelment request has been received. Our team will contact you shortly.',
        ], 201)->header('Access-Control-Allow-Origin', '*');
    }
}
