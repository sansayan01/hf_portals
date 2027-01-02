<?php

namespace App\Http\Controllers;

use App\Models\CareNetworkUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CareNetworkController extends Controller
{
    private function authorizeView()
    {
        if (!auth()->user() || !auth()->user()->hasPermission('care_network.view')) {
            abort(403, 'You do not have permission to view the Care Network.');
        }
    }

    private function authorizeManage()
    {
        if (!auth()->user() || !auth()->user()->hasPermission('care_network.manage')) {
            abort(403, 'You do not have permission to manage the Care Network.');
        }
    }

    /**
     * Admin list — search, district/type/status filters, sortable.
     */
    public function index(Request $request)
    {
        $this->authorizeView();

        // users table has no `name` column — display names live in
        // user_profiles.full_name (see User::profile()). Selecting
        // `name` here caused SQLSTATE[42S22] and a 500 on the list page.
        $query = CareNetworkUnit::with([
            'creator:id,email',
            'creator.profile:id,user_id,full_name',
            'updater:id,email',
            'updater.profile:id,user_id,full_name',
        ])->withCount('doctors');

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('area', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('district')) {
            $query->where('district', $request->input('district'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }
        if ($request->filled('featured')) {
            $query->where('is_featured', true);
        }

        $units = $query->orderBy('sort_order')->orderBy('name')
            ->paginate(20)->withQueryString();

        $districts = CareNetworkUnit::select('district')
            ->whereNotNull('district')->where('district', '!=', '')
            ->distinct()->orderBy('district')->pluck('district');

        $stats = [
            'total' => CareNetworkUnit::count(),
            'active' => CareNetworkUnit::where('is_active', true)->count(),
            'featured' => CareNetworkUnit::where('is_featured', true)->count(),
            'districts' => $districts->count(),
        ];

        return view('care_network.index', compact('units', 'districts', 'stats'));
    }

    public function create()
    {
        $this->authorizeManage();
        $districts = $this->knownDistricts();
        $featuredCount = CareNetworkUnit::where('is_featured', true)->count();
        return view('care_network.create', compact('districts', 'featuredCount'));
    }

    public function store(Request $request)
    {
        $this->authorizeManage();
        $validated = $this->validatedData($request);
        $this->assertNoDuplicate($validated['name'], $validated['district'] ?? null);
        $this->assertFeaturedLimit($validated['is_featured']);
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();
        $validated['image_path'] = $this->storeImage($request, 'image');
        $validated['logo_path'] = $this->storeImage($request, 'logo');

        $unit = CareNetworkUnit::create($validated);
        $this->syncDoctors($request, $unit);

        // Keep the website cache fresh so the new hospital appears instantly.
        $this->bustPublicCache();

        return redirect()->route('care-network.index')
            ->with('success', '"' . $unit->name . '" added to the Care Network.');
    }

    public function edit(CareNetworkUnit $careNetwork)
    {
        $this->authorizeManage();
        $districts = $this->knownDistricts();
        $featuredCount = CareNetworkUnit::where('is_featured', true)->count();
        return view('care_network.edit', ['unit' => $careNetwork, 'districts' => $districts, 'featuredCount' => $featuredCount]);
    }

    public function update(Request $request, CareNetworkUnit $careNetwork)
    {
        $this->authorizeManage();
        $validated = $this->validatedData($request);
        $this->assertNoDuplicate($validated['name'], $validated['district'] ?? null, $careNetwork->id);
        $this->assertFeaturedLimit($validated['is_featured'], $careNetwork->id);
        $validated['updated_by'] = auth()->id();

        foreach (['image' => 'image_path', 'logo' => 'logo_path'] as $field => $column) {
            $newFile = $this->storeImage($request, $field);
            if ($newFile) {
                if ($careNetwork->{$column}) {
                    Storage::disk('public')->delete($careNetwork->{$column});
                }
                $validated[$column] = $newFile;
            } elseif ($request->boolean('remove_' . $field) && $careNetwork->{$column}) {
                Storage::disk('public')->delete($careNetwork->{$column});
                $validated[$column] = null;
            }
        }

        $careNetwork->update($validated);
        $this->syncDoctors($request, $careNetwork);
        $this->bustPublicCache();

        return redirect()->route('care-network.index')
            ->with('success', '"' . $careNetwork->name . '" updated.');
    }

    /**
     * Quick active/inactive toggle (also used for featured from the list).
     */
    public function toggle(Request $request, CareNetworkUnit $careNetwork)
    {
        $this->authorizeManage();

        $field = in_array($request->input('field'), ['is_active', 'is_featured'], true)
            ? $request->input('field')
            : 'is_active';

        if ($field === 'is_featured' && !$careNetwork->is_featured) {
            $this->assertFeaturedLimit(true, $careNetwork->id);
        }

        $careNetwork->update([
            $field => !$careNetwork->{$field},
            'updated_by' => auth()->id(),
        ]);
        $this->bustPublicCache();

        $label = $field === 'is_active' ? 'visibility' : 'featured status';
        return back()->with('success', '"' . $careNetwork->name . '" ' . $label . ' updated.');
    }

    public function destroy(CareNetworkUnit $careNetwork)
    {
        $this->authorizeManage();

        if ($careNetwork->image_path) {
            Storage::disk('public')->delete($careNetwork->image_path);
        }
        if ($careNetwork->logo_path) {
            Storage::disk('public')->delete($careNetwork->logo_path);
        }
        foreach ($careNetwork->doctors()->get() as $doctor) {
            if ($doctor->photo_path) {
                Storage::disk('public')->delete($doctor->photo_path);
            }
        }
        $name = $careNetwork->name;
        $careNetwork->delete();
        $this->bustPublicCache();

        return redirect()->route('care-network.index')
            ->with('success', '"' . $name . '" removed from the Care Network.');
    }

    // ------------------------------------------------------------------

    /**
     * Guard against accidental duplicate entries (same name + district).
     */
    private function assertNoDuplicate(string $name, ?string $district, ?int $ignoreId = null): void
    {
        $duplicate = CareNetworkUnit::query()
            ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($name))])
            ->when($district, function ($q) use ($district) {
                $q->whereRaw('LOWER(TRIM(district)) = ?', [mb_strtolower(trim($district))]);
            })
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->first();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'name' => '"' . $duplicate->name . '" is already in the Care Network (same name & district). Edit that entry instead of adding a duplicate.',
            ]);
        }
    }

    /**
     * Homepage highlighted section shows at most 6 featured units.
     */
    private function assertFeaturedLimit(bool $wantsFeatured, ?int $ignoreId = null): void
    {
        if (!$wantsFeatured) {
            return;
        }
        $count = CareNetworkUnit::where('is_featured', true)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->count();

        if ($count >= 6) {
            throw ValidationException::withMessages([
                'is_featured' => 'Homepage featured limit is 6 units. Turn off Featured on another unit first.',
            ]);
        }
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:hospital,nursing_home,diagnostic,pharmacy',
            'district' => 'nullable|string|max:80',
            'area' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:30',
            'phone_alt' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'description' => 'nullable|string|max:1500',
            'benefits' => 'nullable|string|max:255',
            'concession' => 'nullable|string|max:255',
            'timings' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
            'maps_url' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'empanelled_since' => 'nullable|date',
            'specialties' => 'nullable|array',
            'specialties.*' => 'string|max:80',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:80',
            'doctors' => 'nullable|array',
            'doctors.*.id' => 'nullable|integer',
            'doctors.*.name' => 'nullable|string|max:150',
            'doctors.*.specialty' => 'nullable|string|max:120',
            'doctors.*.qualification' => 'nullable|string|max:200',
            'doctors.*.designation' => 'nullable|string|max:150',
            'doctors.*.opd_timings' => 'nullable|string|max:255',
            'doctors.*.reg_no' => 'nullable|string|max:80',
            'doctors.*.phone' => 'nullable|string|max:30',
            'doctor_photos' => 'nullable|array',
            'doctor_photos.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data['specialties'] = array_values(array_unique(array_filter(array_map(
            fn ($v) => trim((string) $v),
            $data['specialties'] ?? []
        ))));
        $data['facilities'] = array_values(array_unique(array_filter(array_map(
            fn ($v) => trim((string) $v),
            $data['facilities'] ?? []
        ))));
        unset($data['doctors'], $data['doctor_photos'], $data['doctors_present']);
        $data['show_phone'] = $request->boolean('show_phone');
        $data['is_emergency_24x7'] = $request->boolean('is_emergency_24x7');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /**
     * Sync the repeatable doctors list for a unit.
     * Rows are matched by id (when present), otherwise created; removed rows
     * are deleted along with their uploaded photos.
     */
    private function syncDoctors(Request $request, CareNetworkUnit $unit): void
    {
        if (!$request->boolean('doctors_present')) {
            return;
        }

        $rows = $request->input('doctors', []);
        if (!is_array($rows)) {
            $rows = [];
        }
        $files = $request->file('doctor_photos', []);
        if (!is_array($files)) {
            $files = [];
        }

        $keptIds = [];
        $order = 0;

        foreach ($rows as $index => $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $data = [
                'name' => $name,
                'specialty' => $this->nullableTrim($row['specialty'] ?? null),
                'qualification' => $this->nullableTrim($row['qualification'] ?? null),
                'designation' => $this->nullableTrim($row['designation'] ?? null),
                'opd_timings' => $this->nullableTrim($row['opd_timings'] ?? null),
                'reg_no' => $this->nullableTrim($row['reg_no'] ?? null),
                'phone' => $this->nullableTrim($row['phone'] ?? null),
                'is_active' => !empty($row['is_active']),
                'sort_order' => $order++,
            ];

            $id = isset($row['id']) ? (int) $row['id'] : 0;
            $doctor = $id ? $unit->doctors()->whereKey($id)->first() : null;
            $photo = $files[$index] ?? null;

            if ($doctor) {
                if ($photo) {
                    if ($doctor->photo_path) {
                        Storage::disk('public')->delete($doctor->photo_path);
                    }
                    $data['photo_path'] = $photo->store('care_network/doctors', 'public');
                } elseif (!empty($row['remove_photo']) && $doctor->photo_path) {
                    Storage::disk('public')->delete($doctor->photo_path);
                    $data['photo_path'] = null;
                }
                $doctor->update($data);
                $keptIds[] = $doctor->id;
            } else {
                $data['photo_path'] = $photo ? $photo->store('care_network/doctors', 'public') : null;
                $created = $unit->doctors()->create($data);
                $keptIds[] = $created->id;
            }
        }

        foreach ($unit->doctors()->get() as $existing) {
            if (!in_array($existing->id, $keptIds, true)) {
                if ($existing->photo_path) {
                    Storage::disk('public')->delete($existing->photo_path);
                }
                $existing->delete();
            }
        }
    }

    private function nullableTrim($value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }

    private function storeImage(Request $request, string $field = 'image'): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }
        return $request->file($field)->store('care_network', 'public');
    }

    private function knownDistricts()
    {
        return CareNetworkUnit::select('district')
            ->whereNotNull('district')->where('district', '!=', '')
            ->distinct()->orderBy('district')->pluck('district');
    }

    /**
     * The public website fetches the Care Network API with a short cache.
     * Bust it here if a cache key exists so edits go live immediately.
     */
    private function bustPublicCache(): void
    {
        try {
            Cache::forget('care_network_public_v1');
        } catch (\Throwable $e) {
            // Cache driver unavailable — safe to ignore.
        }
    }
}
