{{--
    Care Network unit form (create + edit).
    $unit  : CareNetworkUnit|null
    $districts: Collection of known district names (datalist)
--}}
@php
    $cnModel = \App\Models\CareNetworkUnit::class;
    $existingDoctors = old('doctors', isset($unit) && $unit
        ? $unit->doctors->map(fn ($d) => [
            'id' => $d->id,
            'name' => $d->name,
            'specialty' => $d->specialty,
            'qualification' => $d->qualification,
            'designation' => $d->designation,
            'opd_timings' => $d->opd_timings,
            'reg_no' => $d->reg_no,
            'phone' => $d->phone,
            'is_active' => $d->is_active,
            'photo_url' => $d->photo_url,
        ])->all()
        : []);
    if (!is_array($existingDoctors)) { $existingDoctors = []; }
    $existingDoctors = array_values($existingDoctors);
    if (count($existingDoctors) === 0) {
        $existingDoctors = [[
            'id' => null, 'name' => '', 'specialty' => '', 'qualification' => '',
            'designation' => '', 'opd_timings' => '', 'reg_no' => '', 'phone' => '',
            'is_active' => true, 'photo_url' => null,
        ]];
    }
    $selSpec = array_values(array_unique(array_filter(old('specialties', $unit->specialties ?? []))));
    $selFac = array_values(array_unique(array_filter(old('facilities', $unit->facilities ?? []))));
    $allSpec = $cnModel::specialtyOptions();
    $allFac = $cnModel::facilityOptions();
@endphp

<style>
    .cn-section-title { font-size:13px; font-weight:800; letter-spacing:.05em; text-transform:uppercase; color:#0f172a; display:flex; align-items:center; gap:8px; }
    .dark .cn-section-title { color:#fff; }
    .cn-picker { border:1px solid #e2e8f0; border-radius:14px; background:#fff; padding:12px; }
    .dark .cn-picker { border-color:rgba(255,255,255,.1); background:#121826; }
    .cn-picker-selected { display:flex; flex-wrap:wrap; gap:6px; min-height:30px; margin-bottom:10px; }
    .cn-picker-empty { font-size:11.5px; color:#94a3b8; align-self:center; }
    .cn-sel-chip { display:inline-flex; align-items:center; gap:5px; padding:4px 9px; border-radius:999px; background:rgba(5,150,105,.12); color:#047857; font-size:11.5px; font-weight:800; border:1px solid rgba(5,150,105,.28); }
    .dark .cn-sel-chip { color:#6ee7b7; }
    .cn-sel-chip button { border:none; background:transparent; color:inherit; cursor:pointer; font-size:13px; line-height:1; padding:0; opacity:.75; }
    .cn-sel-chip button:hover { opacity:1; }
    .cn-picker-bar { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
    .cn-picker-search { flex:1; display:flex; align-items:center; gap:7px; border:1px solid #e2e8f0; border-radius:9px; padding:0 10px; min-height:36px; }
    .dark .cn-picker-search { border-color:rgba(255,255,255,.1); }
    .cn-picker-search input { flex:1; border:none; outline:none; background:transparent; font-size:12.5px; color:#0f172a; padding:7px 0; }
    .dark .cn-picker-search input { color:#e2e8f0; }
    .cn-picker-clear { border:1px solid #e2e8f0; background:transparent; color:#64748b; border-radius:9px; padding:7px 11px; font-size:11.5px; font-weight:700; cursor:pointer; }
    .dark .cn-picker-clear { border-color:rgba(255,255,255,.1); color:#94a3b8; }
    .cn-picker-cats { display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; }
    .cn-cat { border:1px solid #e2e8f0; background:#f8fafc; color:#475569; border-radius:999px; padding:4px 10px; font-size:10.5px; font-weight:700; cursor:pointer; }
    .dark .cn-cat { border-color:rgba(255,255,255,.09); background:rgba(255,255,255,.04); color:#94a3b8; }
    .cn-cat.is-active { background:#059669; border-color:#059669; color:#fff; }
    .cn-picker-options { max-height:236px; overflow-y:auto; padding-right:4px; display:grid; gap:12px; }
    .cn-pick-group-label { font-size:10px; font-weight:800; text-transform:uppercase; letter-spacing:.09em; color:#94a3b8; margin-bottom:6px; }
    .cn-pick-opts { display:flex; flex-wrap:wrap; gap:6px; }
    .cn-opt { border:1px solid #e2e8f0; background:#fff; color:#475569; border-radius:999px; padding:5px 10px; font-size:11.5px; font-weight:600; cursor:pointer; transition:all .15s; }
    .dark .cn-opt { border-color:rgba(255,255,255,.1); background:#0f172a; color:#cbd5e1; }
    .cn-opt:hover { border-color:#34d399; color:#047857; }
    .cn-opt.is-on { background:#059669; border-color:#059669; color:#fff; box-shadow:0 2px 8px rgba(5,150,105,.3); }
    .cn-picker-custom { display:flex; gap:7px; margin-top:10px; padding-top:10px; border-top:1px dashed #e2e8f0; }
    .dark .cn-picker-custom { border-color:rgba(255,255,255,.09); }
    .cn-picker-custom input { flex:1; border:1px solid #e2e8f0; border-radius:9px; padding:8px 11px; font-size:12px; background:transparent; color:#0f172a; outline:none; }
    .dark .cn-picker-custom input { border-color:rgba(255,255,255,.1); color:#e2e8f0; }
    .cn-picker-custom button { border:1px solid rgba(5,150,105,.35); background:rgba(5,150,105,.08); color:#047857; border-radius:9px; padding:8px 12px; font-size:11.5px; font-weight:800; cursor:pointer; white-space:nowrap; }
    .dark .cn-picker-custom button { color:#6ee7b7; }
    .cn-doc-list { display:grid; gap:12px; }
    .cn-doc-row { border:1px solid #e2e8f0; border-radius:14px; padding:13px; background:#fbfdff; }
    .dark .cn-doc-row { border-color:rgba(255,255,255,.1); background:rgba(255,255,255,.025); }
    .cn-doc-head { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px; }
    .cn-doc-num { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.08em; color:#059669; }
    .cn-icon-mini { width:27px; height:27px; border-radius:8px; border:1px solid #e2e8f0; background:#fff; color:#64748b; cursor:pointer; display:inline-grid; place-items:center; font-size:12px; font-weight:800; }
    .dark .cn-icon-mini { border-color:rgba(255,255,255,.1); background:#0f172a; color:#94a3b8; }
    .cn-icon-mini:hover { color:#059669; border-color:#34d399; }
    .cn-icon-mini.is-danger:hover { color:#e11d48; border-color:#fda4af; }
    .cn-field-label { display:block; font-size:11.5px; font-weight:700; color:#475569; margin-bottom:5px; }
    .dark .cn-field-label { color:#cbd5e1; }
    .cn-doc-photo { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .cn-doc-photo img { width:46px; height:46px; border-radius:50%; object-fit:cover; border:2px solid #fff; box-shadow:0 2px 8px rgba(0,0,0,.12); }
    .cn-doc-empty { text-align:center; padding:26px 14px; border:1px dashed #cbd5e1; border-radius:14px; color:#94a3b8; font-size:12px; }
    .dark .cn-doc-empty { border-color:rgba(255,255,255,.12); }

    /* Live passport preview */
    .cnpv { max-width:350px; border-radius:20px; overflow:hidden; background:linear-gradient(160deg,#fffdf7,#f6efdf); border:1px solid rgba(184,134,43,.55); box-shadow:0 22px 44px -22px rgba(0,0,0,.55); color:#10231d; }
    .cnpv-cover { position:relative; height:140px; background:linear-gradient(135deg,#0b1a3a,#0d5c46 130%); display:grid; place-items:center; overflow:hidden; }
    .cnpv-cover:before { content:""; position:absolute; inset:0; background-image:radial-gradient(rgba(232,197,121,.22) 1px, transparent 1.4px); background-size:15px 15px; opacity:.6; }
    .cnpv-cover img { position:relative; width:100%; height:100%; object-fit:cover; z-index:1; }
    .cnpv-mono { position:relative; z-index:1; font-family:var(--font-display, Georgia, serif); font-size:3rem; font-weight:800; color:rgba(232,197,121,.3); letter-spacing:-.05em; }
    .cnpv-type { position:absolute; top:10px; left:10px; z-index:3; font-size:8.5px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#f5e6bd; background:rgba(8,16,32,.72); border:1px solid rgba(232,197,121,.5); padding:3px 8px; border-radius:999px; }
    .cnpv-seal { position:absolute; top:10px; right:10px; z-index:3; font-size:8px; font-weight:800; letter-spacing:.06em; color:#2c1e05; background:linear-gradient(135deg,#f9e6b0,#d4a545 48%,#f5d98f 62%,#b8862b); border:1px solid rgba(255,255,255,.55); padding:3px 8px; border-radius:999px; }
    .cnpv-logo { position:absolute; left:14px; bottom:-16px; z-index:4; width:40px; height:40px; border-radius:11px; object-fit:contain; background:#fff; border:2px solid #fffdf7; box-shadow:0 5px 12px -4px rgba(0,0,0,.35); }
    .cnpv-body { padding:16px 16px 14px; }
    .cnpv-loc { font-size:9px; font-weight:800; letter-spacing:.09em; text-transform:uppercase; color:#0d5c46; }
    .cnpv-name { font-family:var(--font-display, Georgia, serif); font-size:16px; font-weight:800; line-height:1.15; margin-top:4px; color:#10231d; }
    .cnpv-div { display:flex; align-items:center; gap:6px; margin:9px 0; color:#b8862b; font-size:8px; }
    .cnpv-div span { flex:1; height:1px; background:rgba(184,134,43,.4); }
    .cnpv-priv { background:rgba(184,134,43,.11); border-left:2px solid #b8862b; border-radius:0 9px 9px 0; padding:7px 9px; }
    .cnpv-priv small { display:block; font-size:7.5px; font-weight:800; letter-spacing:.12em; color:#9a6f1c; }
    .cnpv-priv p { font-size:10.5px; font-weight:700; color:#3c2f12; margin-top:2px; line-height:1.35; }
    .cnpv-grid { display:grid; grid-template-columns:repeat(3,1fr); margin-top:11px; border-top:1px solid rgba(184,134,43,.25); border-bottom:1px solid rgba(184,134,43,.25); }
    .cnpv-grid div { padding:7px 4px; text-align:center; }
    .cnpv-grid div + div { border-left:1px solid rgba(184,134,43,.2); }
    .cnpv-grid small { display:block; font-size:7px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#7c8b7f; }
    .cnpv-grid strong { display:block; font-size:13px; font-weight:800; color:#10231d; margin-top:1px; }
    .cnpv-docs { display:flex; align-items:center; gap:6px; margin-top:10px; }
    .cnpv-av { width:22px; height:22px; border-radius:50%; background:linear-gradient(135deg,#0d5c46,#083a2e); color:#f5e6bd; font-size:7.5px; font-weight:800; display:grid; place-items:center; border:1.5px solid #fffdf7; margin-left:-7px; }
    .cnpv-av:first-child { margin-left:0; }
    .cnpv-docs span { font-size:9.5px; font-weight:700; color:#475569; }
    .cnpv-tags { display:flex; flex-wrap:wrap; gap:4px; margin-top:9px; }
    .cnpv-tag { font-size:8.5px; font-weight:700; padding:2px 7px; border-radius:999px; background:rgba(13,92,70,.1); color:#0d5c46; border:1px solid rgba(13,92,70,.18); }
    .cnpv-foot { display:flex; align-items:center; justify-content:space-between; margin-top:12px; padding-top:10px; border-top:1px dashed rgba(184,134,43,.35); }
    .cnpv-foot span { font-size:9.5px; font-weight:800; letter-spacing:.06em; text-transform:uppercase; color:#0d5c46; }
</style>

<div class="space-y-5">
    @if($errors->any())
        <div class="rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-300 px-4 py-3 text-[13px] font-semibold">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input type="hidden" name="doctors_present" value="1">

    {{-- 1. Identity & Location --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">🏥</span> Hospital / Unit Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div class="sm:col-span-2">
                <label class="cn-field-label">Hospital / Nursing Home Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required maxlength="150" value="{{ old('name', $unit->name ?? '') }}" placeholder="e.g. Sunrise Nursing Home" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">Same name + district ka duplicate automatically block hota hai.</p>
            </div>
            <div>
                <label class="cn-field-label">Type <span class="text-rose-500">*</span></label>
                <select name="type" required class="cn-input">
                    @foreach($cnModel::TYPE_LABELS as $val => $label)
                        <option value="{{ $val }}" @selected(old('type', $unit->type ?? 'hospital') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="cn-field-label">Sort Order</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $unit->sort_order ?? 0) }}" class="cn-input" title="Chhota number = pehle dikhega">
            </div>
            <div>
                <label class="cn-field-label">District</label>
                <input type="text" name="district" list="cn-districts" maxlength="80" value="{{ old('district', $unit->district ?? '') }}" placeholder="e.g. North 24 Parganas" class="cn-input">
                <datalist id="cn-districts">@foreach($districts as $d)<option value="{{ $d }}">@endforeach</datalist>
            </div>
            <div>
                <label class="cn-field-label">Area / Locality</label>
                <input type="text" name="area" maxlength="120" value="{{ old('area', $unit->area ?? '') }}" placeholder="e.g. Dumdum, Nagerbazar" class="cn-input">
            </div>
            <div class="sm:col-span-2">
                <label class="cn-field-label">Full Address (with landmark &amp; PIN)</label>
                <textarea name="address" rows="2" maxlength="500" placeholder="Street, landmark, PIN…" class="cn-input resize-none">{{ old('address', $unit->address ?? '') }}</textarea>
            </div>
            <div>
                <label class="cn-field-label">Google Maps Link</label>
                <input type="text" name="maps_url" maxlength="500" value="{{ old('maps_url', $unit->maps_url ?? '') }}" placeholder="https://maps.google.com/… (optional)" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Empanelled Since</label>
                <input type="date" name="empanelled_since" value="{{ old('empanelled_since', isset($unit->empanelled_since) ? $unit->empanelled_since->format('Y-m-d') : '') }}" class="cn-input">
            </div>
        </div>
    </section>

    {{-- 2. Care Information --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-sky-500/15 text-sky-600 grid place-items-center">✚</span> Care Information &amp; Member Benefits</h3>
        <div class="space-y-5 mt-5">
            <div>
                <label class="cn-field-label">Specialties <span class="text-slate-400 font-normal">(search, category filter ya custom add karo)</span></label>
                <div class="cn-picker" data-cn-picker="specialties" data-selected="{{ json_encode($selSpec) }}">
                    <div class="cn-picker-selected" data-picker-selected></div>
                    <div class="cn-picker-bar">
                        <div class="cn-picker-search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <input type="search" data-picker-search placeholder="Search specialties…" aria-label="Search specialties">
                        </div>
                        <button type="button" class="cn-picker-clear" data-picker-clear>Clear</button>
                    </div>
                    <div class="cn-picker-cats" data-picker-cats>
                        <button type="button" class="cn-cat is-active" data-cat="all">All</button>
                        @foreach($cnModel::SPECIALTY_GROUPS as $cat => $items)
                            <button type="button" class="cn-cat" data-cat="{{ $cat }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                    <div class="cn-picker-options" data-picker-options>
                        @foreach($cnModel::SPECIALTY_GROUPS as $cat => $items)
                            <div class="cn-pick-group" data-group="{{ $cat }}">
                                <div class="cn-pick-group-label">{{ $cat }}</div>
                                <div class="cn-pick-opts">
                                    @foreach($items as $item)
                                        <button type="button" class="cn-opt" data-value="{{ $item }}" data-cat="{{ $cat }}">{{ $item }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="cn-picker-custom">
                        <input type="text" data-picker-custom-input placeholder="Custom specialty likho…" maxlength="80">
                        <button type="button" data-picker-custom-add>+ Add custom</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="cn-field-label">Facilities</label>
                <div class="cn-picker" data-cn-picker="facilities" data-selected="{{ json_encode($selFac) }}">
                    <div class="cn-picker-selected" data-picker-selected></div>
                    <div class="cn-picker-bar">
                        <div class="cn-picker-search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <input type="search" data-picker-search placeholder="Search facilities…" aria-label="Search facilities">
                        </div>
                        <button type="button" class="cn-picker-clear" data-picker-clear>Clear</button>
                    </div>
                    <div class="cn-picker-cats" data-picker-cats>
                        <button type="button" class="cn-cat is-active" data-cat="all">All</button>
                        @foreach($cnModel::FACILITY_GROUPS as $cat => $items)
                            <button type="button" class="cn-cat" data-cat="{{ $cat }}">{{ $cat }}</button>
                        @endforeach
                    </div>
                    <div class="cn-picker-options" data-picker-options>
                        @foreach($cnModel::FACILITY_GROUPS as $cat => $items)
                            <div class="cn-pick-group" data-group="{{ $cat }}">
                                <div class="cn-pick-group-label">{{ $cat }}</div>
                                <div class="cn-pick-opts">
                                    @foreach($items as $item)
                                        <button type="button" class="cn-opt" data-value="{{ $item }}" data-cat="{{ $cat }}">{{ $item }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="cn-picker-custom">
                        <input type="text" data-picker-custom-input placeholder="Custom facility likho…" maxlength="80">
                        <button type="button" data-picker-custom-add>+ Add custom</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="cn-field-label">OPD / Visiting Timings</label>
                    <input type="text" name="timings" maxlength="255" value="{{ old('timings', $unit->timings ?? '') }}" placeholder="e.g. Mon–Sat · 10:00 AM – 6:00 PM" class="cn-input">
                </div>
                <div>
                    <label class="cn-field-label">Member Concession / Offer</label>
                    <input type="text" name="concession" maxlength="255" value="{{ old('concession', $unit->concession ?? '') }}" placeholder="e.g. Up to 15% off on OPD for HF Premium members" class="cn-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="cn-field-label">Highlight Benefit Line (card pe dikhega)</label>
                    <input type="text" name="benefits" maxlength="255" value="{{ old('benefits', $unit->benefits ?? '') }}" placeholder="e.g. Priority admission · OT assistance · Member concession" class="cn-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="cn-field-label">Description (detail page pe)</label>
                    <textarea name="description" rows="3" maxlength="1500" placeholder="Hospital ke baare mein jaankari, specialties, HF members ke liye kya suvidha…" class="cn-input resize-none">{{ old('description', $unit->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="cn-field-label">Official Website</label>
                    <input type="text" name="website" maxlength="255" value="{{ old('website', $unit->website ?? '') }}" placeholder="https://…" class="cn-input">
                </div>
                <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-emerald-500/25 bg-emerald-500/[0.06] px-4 py-3 self-end">
                    <input type="checkbox" name="is_emergency_24x7" value="1" class="w-4 h-4 mt-0.5 accent-emerald-600" @checked(old('is_emergency_24x7', $unit->is_emergency_24x7 ?? false))>
                    <span class="text-[12.5px] font-bold text-slate-700 dark:text-slate-200">24×7 Emergency / Trauma service available</span>
                </label>
            </div>
        </div>
    </section>

    {{-- 3. Doctors --}}
    <section class="cn-card p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-teal-500/15 text-teal-600 grid place-items-center">⚕</span> Doctors on Panel</h3>
                <p class="text-[11.5px] text-slate-400 mt-1">Website card pe doctor count &amp; names, detail page pe poori list dikhegi.</p>
            </div>
            <button type="button" id="cnAddDoctor" class="cn-picker-custom" style="margin:0;padding:0;border:none;">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] border border-emerald-500/35 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-[12px] font-extrabold cursor-pointer">+ Add Doctor</span>
            </button>
        </div>

        <div class="cn-doc-list mt-4" id="cnDoctorList">
            @foreach($existingDoctors as $i => $doc)
                @php
                    $dId = $doc['id'] ?? null;
                    $dPhoto = $doc['photo_url'] ?? null;
                    $dActive = array_key_exists('is_active', $doc) ? (bool) $doc['is_active'] : true;
                @endphp
                <div class="cn-doc-row" data-doctor-row>
                    <input type="hidden" name="doctors[{{ $i }}][id]" value="{{ $dId }}">
                    <input type="hidden" name="doctors[{{ $i }}][is_active]" value="0">
                    <div class="cn-doc-head">
                        <span class="cn-doc-num">Doctor <b data-doc-num>{{ $loop->iteration }}</b></span>
                        <div class="flex items-center gap-1.5">
                            <label class="inline-flex items-center gap-1.5 mr-1 text-[11px] font-bold text-slate-500 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="doctors[{{ $i }}][is_active]" value="1" class="w-3.5 h-3.5 accent-emerald-600" @checked($dActive)> Active
                            </label>
                            <button type="button" class="cn-icon-mini" data-doc-up title="Move up">↑</button>
                            <button type="button" class="cn-icon-mini" data-doc-down title="Move down">↓</button>
                            <button type="button" class="cn-icon-mini is-danger" data-doc-remove title="Remove doctor">✕</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="cn-field-label">Doctor Name</label>
                            <input type="text" name="doctors[{{ $i }}][name]" maxlength="150" value="{{ $doc['name'] ?? '' }}" placeholder="e.g. Dr. Anil Kumar" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Specialty</label>
                            <input type="text" name="doctors[{{ $i }}][specialty]" list="cn-doctor-specialties" maxlength="120" value="{{ $doc['specialty'] ?? '' }}" placeholder="e.g. Cardiology" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Qualification</label>
                            <input type="text" name="doctors[{{ $i }}][qualification]" maxlength="200" value="{{ $doc['qualification'] ?? '' }}" placeholder="e.g. MBBS, MD, DM (Cardiology)" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Designation</label>
                            <input type="text" name="doctors[{{ $i }}][designation]" maxlength="150" value="{{ $doc['designation'] ?? '' }}" placeholder="e.g. Consultant Cardiologist" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">OPD Days &amp; Timings</label>
                            <input type="text" name="doctors[{{ $i }}][opd_timings]" maxlength="255" value="{{ $doc['opd_timings'] ?? '' }}" placeholder="e.g. Mon, Wed, Fri · 10 AM – 2 PM" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Registration No. <span class="text-slate-400 font-normal">(optional)</span></label>
                            <input type="text" name="doctors[{{ $i }}][reg_no]" maxlength="80" value="{{ $doc['reg_no'] ?? '' }}" placeholder="WBMC / NMC Reg. No." class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Consult / Booking Phone <span class="text-slate-400 font-normal">(optional)</span></label>
                            <input type="text" name="doctors[{{ $i }}][phone]" maxlength="30" value="{{ $doc['phone'] ?? '' }}" placeholder="+91 …" class="cn-input">
                        </div>
                        <div>
                            <label class="cn-field-label">Photo <span class="text-slate-400 font-normal">(optional)</span></label>
                            <div class="cn-doc-photo">
                                @if($dPhoto)
                                    <img src="{{ $dPhoto }}" alt="">
                                    <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-500 cursor-pointer">
                                        <input type="checkbox" name="doctors[{{ $i }}][remove_photo]" value="1" class="w-3.5 h-3.5 accent-rose-500"> Remove
                                    </label>
                                @endif
                                <input type="file" name="doctor_photos[{{ $i }}]" accept="image/jpeg,image/png,image/webp" class="cn-input" style="padding:7px 9px;">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="cn-doc-empty mt-3 {{ count($existingDoctors) ? 'hidden' : '' }}" id="cnDoctorEmpty">No doctors added yet — “+ Add Doctor” dabao.</div>
        <datalist id="cn-doctor-specialties">
            @foreach($allSpec as $sp)<option value="{{ $sp }}">@endforeach
        </datalist>
    </section>

    {{-- 4. Contact --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-violet-500/15 text-violet-600 grid place-items-center">☎</span> Contact Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div>
                <label class="cn-field-label">Phone (Reception)</label>
                <input type="text" name="phone" maxlength="30" value="{{ old('phone', $unit->phone ?? '') }}" placeholder="+91 33 …" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Alternate Phone</label>
                <input type="text" name="phone_alt" maxlength="30" value="{{ old('phone_alt', $unit->phone_alt ?? '') }}" placeholder="Optional" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Hospital WhatsApp</label>
                <input type="text" name="whatsapp" maxlength="30" value="{{ old('whatsapp', $unit->whatsapp ?? '') }}" placeholder="+91 … (optional)" class="cn-input">
            </div>
            <label class="flex items-center gap-3 cursor-pointer select-none self-end pb-2">
                <input type="checkbox" name="show_phone" value="1" class="w-4 h-4 accent-emerald-600" @checked(old('show_phone', $unit->show_phone ?? true))>
                <span class="text-[13px] font-semibold text-slate-700 dark:text-slate-300">Phone number website pe public dikhao</span>
            </label>
        </div>
    </section>

    {{-- 5. Photos --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-600 grid place-items-center">🖼</span> Banner Photo &amp; Logo</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">
            <div>
                <label class="cn-field-label">Banner Photo (16:9 card cover)</label>
                @if(!empty($unit->image_path))<img src="{{ asset('storage/' . $unit->image_path) }}" alt="" class="w-full h-28 rounded-xl object-cover border border-slate-200 dark:border-white/10 mb-2">@endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">JPG / PNG / WEBP, max 4 MB.</p>
                @if(!empty($unit->image_path))
                    <label class="flex items-center gap-2 mt-2 cursor-pointer"><input type="checkbox" name="remove_image" value="1" class="w-4 h-4 accent-rose-500"><span class="text-[12px] font-semibold text-rose-500">Current banner hata do</span></label>
                @endif
            </div>
            <div>
                <label class="cn-field-label">Hospital Logo (optional)</label>
                @if(!empty($unit->logo_path))<img src="{{ asset('storage/' . $unit->logo_path) }}" alt="" class="w-20 h-20 rounded-xl object-contain bg-white border border-slate-200 mb-2">@endif
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">Square logo, max 2 MB.</p>
                @if(!empty($unit->logo_path))
                    <label class="flex items-center gap-2 mt-2 cursor-pointer"><input type="checkbox" name="remove_logo" value="1" class="w-4 h-4 accent-rose-500"><span class="text-[12px] font-semibold text-rose-500">Current logo hata do</span></label>
                @endif
            </div>
        </div>
    </section>

    {{-- 6. Visibility --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">👁</span> Website Visibility</h3>
        <div class="space-y-3 mt-5">
            <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-emerald-500/25 bg-emerald-500/[0.06] px-4 py-3">
                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 mt-0.5 accent-emerald-600" @checked(old('is_active', $unit->is_active ?? true))>
                <span><span class="block text-[13px] font-bold text-slate-800 dark:text-slate-100">Live on website</span><span class="block text-[11.5px] text-slate-500 dark:text-slate-400">ON = hforg.in/care-network pe dikhega. OFF = sirf dashboard mein rahega.</span></span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-amber-500/25 bg-amber-500/[0.06] px-4 py-3">
                <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 mt-0.5 accent-amber-500" @checked(old('is_featured', $unit->is_featured ?? false))>
                <span><span class="block text-[13px] font-bold text-slate-800 dark:text-slate-100">Homepage featured</span><span class="block text-[11.5px] text-slate-500 dark:text-slate-400">Homepage ke highlighted "HF Care Network" stage mein dikhega (max 6).</span></span>
            </label>
            @php($featuredUsed = $featuredCount ?? $cnModel::where('is_featured', true)->count())
            <p class="text-[11.5px] text-slate-400">Currently <b>{{ $featuredUsed }}/6</b> units featured on the homepage.</p>
        </div>
    </section>

    {{-- 7. Live card preview --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="cn-section-title"><span class="w-6 h-6 rounded-lg bg-slate-500/15 text-slate-500 grid place-items-center">✦</span> Live Homepage Card Preview</h3>
        <p class="text-[11.5px] text-slate-400 mt-1">Naya "HF Care Passport" card — jaise type karoge, waise update hoga.</p>
        <div class="mt-4 cnpv" id="cnPreview">
            <div class="cnpv-cover" id="cnpvCover">
                <span class="cnpv-mono" id="cnpvMono">HF</span>
                <img id="cnpvPhoto" src="{{ !empty($unit->image_path) ? asset('storage/' . $unit->image_path) : '' }}" alt="" class="{{ !empty($unit->image_path) ? '' : 'hidden' }}" style="{{ !empty($unit->image_path) ? 'display:block' : 'display:none' }}">
                <span class="cnpv-type" id="cnpvType">Hospital</span>
                <span class="cnpv-seal">✦ HF EMPANELLED</span>
                @if(!empty($unit->logo_path))
                    <img class="cnpv-logo" id="cnpvLogo" src="{{ asset('storage/' . $unit->logo_path) }}" alt="">
                @else
                    <img class="cnpv-logo hidden" id="cnpvLogo" src="" alt="">
                @endif
            </div>
            <div class="cnpv-body">
                <div class="cnpv-loc" id="cnpvLoc">AREA · DISTRICT</div>
                <div class="cnpv-name" id="cnpvName">Hospital / Nursing Home Name</div>
                <div class="cnpv-div"><span></span>◆<span></span></div>
                <div class="cnpv-priv" id="cnpvPriv">
                    <small>MEMBER PRIVILEGE</small>
                    <p id="cnpvBenefits">Priority admission · OT assistance · Member concession</p>
                </div>
                <div class="cnpv-grid">
                    <div><small>Doctors</small><strong id="cnpvDoctors">0</strong></div>
                    <div><small>Specialties</small><strong id="cnpvSpecCount">0</strong></div>
                    <div><small>Access</small><strong id="cnpvAccess">OPD</strong></div>
                </div>
                <div class="cnpv-docs" id="cnpvDocs" hidden>
                    <div class="flex" id="cnpvAvatars"></div>
                    <span id="cnpvDocNames"></span>
                </div>
                <div class="cnpv-tags" id="cnpvTags"></div>
                <div class="cnpv-foot"><span>Open care dossier →</span></div>
            </div>
        </div>
    </section>
</div>

<template id="cnDoctorTemplate">
    <div class="cn-doc-row" data-doctor-row>
        <input type="hidden" name="doctors[__IDX__][id]" value="">
        <input type="hidden" name="doctors[__IDX__][is_active]" value="0">
        <div class="cn-doc-head">
            <span class="cn-doc-num">Doctor <b data-doc-num></b></span>
            <div class="flex items-center gap-1.5">
                <label class="inline-flex items-center gap-1.5 mr-1 text-[11px] font-bold text-slate-500 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="doctors[__IDX__][is_active]" value="1" class="w-3.5 h-3.5 accent-emerald-600" checked> Active
                </label>
                <button type="button" class="cn-icon-mini" data-doc-up title="Move up">↑</button>
                <button type="button" class="cn-icon-mini" data-doc-down title="Move down">↓</button>
                <button type="button" class="cn-icon-mini is-danger" data-doc-remove title="Remove doctor">✕</button>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="cn-field-label">Doctor Name</label>
                <input type="text" name="doctors[__IDX__][name]" maxlength="150" placeholder="e.g. Dr. Anil Kumar" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Specialty</label>
                <input type="text" name="doctors[__IDX__][specialty]" list="cn-doctor-specialties" maxlength="120" placeholder="e.g. Cardiology" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Qualification</label>
                <input type="text" name="doctors[__IDX__][qualification]" maxlength="200" placeholder="e.g. MBBS, MD, DM (Cardiology)" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Designation</label>
                <input type="text" name="doctors[__IDX__][designation]" maxlength="150" placeholder="e.g. Consultant Cardiologist" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">OPD Days &amp; Timings</label>
                <input type="text" name="doctors[__IDX__][opd_timings]" maxlength="255" placeholder="e.g. Mon, Wed, Fri · 10 AM – 2 PM" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Registration No. <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="text" name="doctors[__IDX__][reg_no]" maxlength="80" placeholder="WBMC / NMC Reg. No." class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Consult / Booking Phone <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="text" name="doctors[__IDX__][phone]" maxlength="30" placeholder="+91 …" class="cn-input">
            </div>
            <div>
                <label class="cn-field-label">Photo <span class="text-slate-400 font-normal">(optional)</span></label>
                <div class="cn-doc-photo">
                    <input type="file" name="doctor_photos[__IDX__]" accept="image/jpeg,image/png,image/webp" class="cn-input" style="padding:7px 9px;">
                </div>
            </div>
        </div>
    </div>
</template>

<script>
(function () {
    var labels = @json($cnModel::TYPE_LABELS);
    function fireChange(el) {
        var ev;
        try { ev = new CustomEvent('cn:form-change', { bubbles: true }); } catch (e) { ev = document.createEvent('Event'); ev.initEvent('cn:form-change', true, true); }
        (el || document).dispatchEvent(ev);
    }

    /* ── Searchable chip pickers ── */
    document.querySelectorAll('[data-cn-picker]').forEach(function (picker) {
        var name = picker.getAttribute('data-cn-picker');
        var selected;
        try { selected = JSON.parse(picker.getAttribute('data-selected') || '[]'); } catch (e) { selected = []; }
        if (!Array.isArray(selected)) selected = [];
        var selectedEl = picker.querySelector('[data-picker-selected]');
        var searchEl = picker.querySelector('[data-picker-search]');
        var optionsEl = picker.querySelector('[data-picker-options]');
        var catsEl = picker.querySelector('[data-picker-cats]');
        var customEl = picker.querySelector('[data-picker-custom-input]');
        var activeCat = 'all';

        function renderSelected() {
            selectedEl.innerHTML = '';
            if (!selected.length) {
                selectedEl.innerHTML = '<span class="cn-picker-empty">Koi option select nahi — neeche se choose karo ya custom add karo.</span>';
            }
            selected.forEach(function (val, idx) {
                var chip = document.createElement('span');
                chip.className = 'cn-sel-chip';
                chip.innerHTML = '<span></span><button type="button" aria-label="Remove">×</button>';
                chip.querySelector('span').textContent = val;
                chip.querySelector('button').addEventListener('click', function () {
                    selected.splice(idx, 1);
                    renderSelected();
                    syncOptions();
                    fireChange(picker);
                });
                selectedEl.appendChild(chip);
                var hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = name + '[]';
                hidden.value = val;
                selectedEl.appendChild(hidden);
            });
        }
        function syncOptions() {
            picker.querySelectorAll('.cn-opt').forEach(function (btn) {
                btn.classList.toggle('is-on', selected.indexOf(btn.getAttribute('data-value')) !== -1);
            });
        }
        function applyFilter() {
            var q = (searchEl.value || '').trim().toLowerCase();
            picker.querySelectorAll('.cn-pick-group').forEach(function (group) {
                var cat = group.getAttribute('data-group');
                var groupHasVisible = false;
                group.querySelectorAll('.cn-opt').forEach(function (btn) {
                    var val = btn.getAttribute('data-value');
                    var matchQ = !q || val.toLowerCase().indexOf(q) !== -1;
                    var matchCat = activeCat === 'all' || cat === activeCat;
                    var show = matchQ && (q ? true : matchCat);
                    btn.style.display = show ? '' : 'none';
                    if (show) groupHasVisible = true;
                });
                group.style.display = groupHasVisible ? '' : 'none';
            });
        }
        optionsEl.addEventListener('click', function (e) {
            var btn = e.target.closest('.cn-opt');
            if (!btn) return;
            var val = btn.getAttribute('data-value');
            var at = selected.indexOf(val);
            if (at === -1) selected.push(val); else selected.splice(at, 1);
            renderSelected();
            syncOptions();
            fireChange(picker);
        });
        if (catsEl) {
            catsEl.addEventListener('click', function (e) {
                var cat = e.target.closest('.cn-cat');
                if (!cat) return;
                activeCat = cat.getAttribute('data-cat');
                catsEl.querySelectorAll('.cn-cat').forEach(function (c) { c.classList.toggle('is-active', c === cat); });
                applyFilter();
            });
        }
        searchEl.addEventListener('input', applyFilter);
        picker.querySelector('[data-picker-clear]').addEventListener('click', function () {
            selected = [];
            renderSelected();
            syncOptions();
            fireChange(picker);
        });
        function addCustom() {
            var val = (customEl.value || '').trim();
            if (!val) return;
            if (selected.indexOf(val) === -1) selected.push(val);
            customEl.value = '';
            renderSelected();
            syncOptions();
            fireChange(picker);
        }
        picker.querySelector('[data-picker-custom-add]').addEventListener('click', addCustom);
        customEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); addCustom(); }
        });

        renderSelected();
        syncOptions();
        applyFilter();
    });

    /* ── Doctors repeater ── */
    var docList = document.getElementById('cnDoctorList');
    var docEmpty = document.getElementById('cnDoctorEmpty');
    var docTpl = document.getElementById('cnDoctorTemplate');
    var docCounter = {{ count($existingDoctors) }};

    function renumberDoctors() {
        var rows = docList.querySelectorAll('[data-doctor-row]');
        rows.forEach(function (row, i) {
            var num = row.querySelector('[data-doc-num]');
            if (num) num.textContent = i + 1;
        });
        if (docEmpty) docEmpty.classList.toggle('hidden', rows.length > 0);
    }
    if (docList) {
        docList.addEventListener('click', function (e) {
            var row = e.target.closest('[data-doctor-row]');
            if (!row) return;
            if (e.target.closest('[data-doc-remove]')) {
                row.remove();
                renumberDoctors();
                fireChange(docList);
            } else if (e.target.closest('[data-doc-up]')) {
                var prev = row.previousElementSibling;
                if (prev) { docList.insertBefore(row, prev); renumberDoctors(); fireChange(docList); }
            } else if (e.target.closest('[data-doc-down]')) {
                var next = row.nextElementSibling;
                if (next) { docList.insertBefore(next, row); renumberDoctors(); fireChange(docList); }
            }
        });
    }
    var addDocBtn = document.getElementById('cnAddDoctor');
    if (addDocBtn && docList && docTpl) {
        addDocBtn.addEventListener('click', function () {
            var idx = docCounter++;
            var html = docTpl.innerHTML.replace(/__IDX__/g, String(idx));
            var wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            var row = wrap.firstElementChild;
            docList.appendChild(row);
            renumberDoctors();
            fireChange(docList);
            var firstInput = row.querySelector('input[name$="[name]"]');
            if (firstInput) firstInput.focus();
        });
    }

    /* ── Live preview ── */
    function val(n) {
        var el = document.querySelector('[name="' + n + '"]:not([type="checkbox"])');
        return el ? String(el.value || '').trim() : '';
    }
    function txt(id, s) { var el = document.getElementById(id); if (el) el.textContent = s; }
    function initialsOf(name) {
        return String(name || 'HF').trim().split(/\s+/).filter(Boolean).slice(0, 2).map(function (w) { return w.charAt(0); }).join('').toUpperCase() || 'HF';
    }
    function updatePreview() {
        var name = val('name') || 'Hospital / Nursing Home Name';
        var typeVal = val('type') || 'hospital';
        txt('cnpvName', name);
        txt('cnpvType', labels[typeVal] || 'Hospital');
        txt('cnpvLoc', [(val('area') || 'AREA'), (val('district') || 'DISTRICT')].join(' · ').toUpperCase());
        var benefit = val('benefits') || val('concession') || 'Priority admission · OT assistance · Member concession';
        txt('cnpvBenefits', benefit);
        txt('cnpvMono', initialsOf(name));

        var specCount = document.querySelectorAll('[data-cn-picker="specialties"] [data-picker-selected] input[type="hidden"]').length;
        var docNames = [];
        document.querySelectorAll('[data-doctor-row]').forEach(function (row) {
            var inp = row.querySelector('input[name$="[name]"]');
            if (inp && inp.value.trim()) docNames.push(inp.value.trim());
        });
        txt('cnpvDoctors', docNames.length ? String(docNames.length) : '—');
        txt('cnpvSpecCount', specCount ? String(specCount) : '—');
        var emerg = document.querySelector('[name="is_emergency_24x7"]');
        txt('cnpvAccess', emerg && emerg.checked ? '24×7' : 'OPD');

        var docsWrap = document.getElementById('cnpvDocs');
        if (docsWrap) {
            docsWrap.hidden = docNames.length === 0;
            var avWrap = document.getElementById('cnpvAvatars');
            if (avWrap) {
                avWrap.innerHTML = '';
                docNames.slice(0, 3).forEach(function (n) {
                    var av = document.createElement('span');
                    av.className = 'cnpv-av';
                    av.textContent = initialsOf(n.replace(/^Dr\.?\s*/i, ''));
                    avWrap.appendChild(av);
                });
            }
            var shown = docNames.slice(0, 2).map(function (n) { return n.replace(/^Dr\.?\s*/i, 'Dr. '); }).join(', ');
            txt('cnpvDocNames', shown + (docNames.length > 2 ? ' +' + (docNames.length - 2) + ' more' : ''));
        }

        var tags = document.getElementById('cnpvTags');
        if (tags) {
            tags.innerHTML = '';
            var specs = Array.prototype.slice.call(document.querySelectorAll('[data-cn-picker="specialties"] [data-picker-selected] input[type="hidden"]')).map(function (i) { return i.value; }).slice(0, 3);
            specs.forEach(function (t) {
                var s = document.createElement('span');
                s.className = 'cnpv-tag';
                s.textContent = t;
                tags.appendChild(s);
            });
        }

        var img = document.getElementById('cnpvPhoto');
        var mono = document.getElementById('cnpvMono');
        var logo = document.getElementById('cnpvLogo');
        var file = document.querySelector('input[name="image"]');
        if (file && file.files && file.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                if (img) { img.src = e.target.result; img.classList.remove('hidden'); img.style.display = 'block'; }
                if (mono) mono.style.display = 'none';
            };
            reader.readAsDataURL(file.files[0]);
        }
        var logoFile = document.querySelector('input[name="logo"]');
        if (logoFile && logoFile.files && logoFile.files[0] && logo) {
            var lr = new FileReader();
            lr.onload = function (e) { logo.src = e.target.result; logo.classList.remove('hidden'); logo.style.display = 'block'; };
            lr.readAsDataURL(logoFile.files[0]);
        }
    }
    ['input', 'change', 'cn:form-change'].forEach(function (evt) {
        document.addEventListener(evt, updatePreview);
    });
    updatePreview();
    renumberDoctors();
})();
</script>
