{{--
    Care Network unit form (create + edit).
    $unit  : CareNetworkUnit|null
    $districts: Collection of known district names (datalist)
--}}
@php($cnModel = \App\Models\CareNetworkUnit::class)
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

    {{-- 1. Identity & Location --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">🏥</span>
            Hospital / Unit Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Hospital / Nursing Home Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required maxlength="150" value="{{ old('name', $unit->name ?? '') }}" placeholder="e.g. Sunrise Nursing Home" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">Same name + district ka duplicate automatically block hota hai.</p>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Type <span class="text-rose-500">*</span></label>
                <select name="type" required class="cn-input">
                    @foreach($cnModel::TYPE_LABELS as $val => $label)
                        <option value="{{ $val }}" @selected(old('type', $unit->type ?? 'hospital') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $unit->sort_order ?? 0) }}" class="cn-input" title="Chhota number = pehle dikhega">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">District</label>
                <input type="text" name="district" list="cn-districts" maxlength="80" value="{{ old('district', $unit->district ?? '') }}" placeholder="e.g. North 24 Parganas" class="cn-input">
                <datalist id="cn-districts">@foreach($districts as $d)<option value="{{ $d }}">@endforeach</datalist>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Area / Locality</label>
                <input type="text" name="area" maxlength="120" value="{{ old('area', $unit->area ?? '') }}" placeholder="e.g. Dumdum, Nagerbazar" class="cn-input">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Full Address (with landmark &amp; PIN)</label>
                <textarea name="address" rows="2" maxlength="500" placeholder="Street, landmark, PIN…" class="cn-input resize-none">{{ old('address', $unit->address ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Google Maps Link</label>
                <input type="text" name="maps_url" maxlength="500" value="{{ old('maps_url', $unit->maps_url ?? '') }}" placeholder="https://maps.google.com/… (optional)" class="cn-input">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Empanelled Since</label>
                <input type="date" name="empanelled_since" value="{{ old('empanelled_since', isset($unit->empanelled_since) ? $unit->empanelled_since->format('Y-m-d') : '') }}" class="cn-input">
            </div>
        </div>
    </section>

    {{-- 2. Care Information --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-sky-500/15 text-sky-600 grid place-items-center">✚</span>
            Care Information &amp; Member Benefits
        </h3>
        <div class="space-y-4 mt-5">
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-2">Specialties (website detail page pe dikhenge)</label>
                <div class="flex flex-wrap gap-2">
                    @php($selSpec = old('specialties', $unit->specialties ?? []))
                    @foreach($cnModel::SPECIALTY_OPTIONS as $sp)
                        <label class="cursor-pointer select-none">
                            <input type="checkbox" name="specialties[]" value="{{ $sp }}" class="peer sr-only" @checked(in_array($sp, $selSpec))>
                            <span class="inline-block px-3 py-1.5 rounded-full text-[11.5px] font-bold border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition">{{ $sp }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-2">Facilities</label>
                <div class="flex flex-wrap gap-2">
                    @php($selFac = old('facilities', $unit->facilities ?? []))
                    @foreach($cnModel::FACILITY_OPTIONS as $fc)
                        <label class="cursor-pointer select-none">
                            <input type="checkbox" name="facilities[]" value="{{ $fc }}" class="peer sr-only" @checked(in_array($fc, $selFac))>
                            <span class="inline-block px-3 py-1.5 rounded-full text-[11.5px] font-bold border border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 peer-checked:bg-sky-600 peer-checked:text-white peer-checked:border-sky-600 transition">{{ $fc }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">OPD / Visiting Timings</label>
                    <input type="text" name="timings" maxlength="255" value="{{ old('timings', $unit->timings ?? '') }}" placeholder="e.g. Mon–Sat · 10:00 AM – 6:00 PM" class="cn-input">
                </div>
                <div>
                    <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Member Concession / Offer</label>
                    <input type="text" name="concession" maxlength="255" value="{{ old('concession', $unit->concession ?? '') }}" placeholder="e.g. Up to 15% off on OPD for HF Premium members" class="cn-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Highlight Benefit Line (card pe dikhega)</label>
                    <input type="text" name="benefits" maxlength="255" value="{{ old('benefits', $unit->benefits ?? '') }}" placeholder="e.g. Priority admission · OT assistance · Member concession" class="cn-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Description (detail page pe)</label>
                    <textarea name="description" rows="3" maxlength="1500" placeholder="Hospital ke baare mein jaankari, specialties, HF members ke liye kya suvidha…" class="cn-input resize-none">{{ old('description', $unit->description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Official Website</label>
                    <input type="text" name="website" maxlength="255" value="{{ old('website', $unit->website ?? '') }}" placeholder="https://…" class="cn-input">
                </div>
                <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-emerald-500/25 bg-emerald-500/[0.06] px-4 py-3 self-end">
                    <input type="checkbox" name="is_emergency_24x7" value="1" class="w-4 h-4 mt-0.5 accent-emerald-600" @checked(old('is_emergency_24x7', $unit->is_emergency_24x7 ?? false))>
                    <span class="text-[12.5px] font-bold text-slate-700 dark:text-slate-200">24×7 Emergency / Trauma service available</span>
                </label>
            </div>
        </div>
    </section>

    {{-- 3. Contact --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-violet-500/15 text-violet-600 grid place-items-center">☎</span>
            Contact Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Phone (Reception)</label>
                <input type="text" name="phone" maxlength="30" value="{{ old('phone', $unit->phone ?? '') }}" placeholder="+91 33 …" class="cn-input">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Alternate Phone</label>
                <input type="text" name="phone_alt" maxlength="30" value="{{ old('phone_alt', $unit->phone_alt ?? '') }}" placeholder="Optional" class="cn-input">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Hospital WhatsApp</label>
                <input type="text" name="whatsapp" maxlength="30" value="{{ old('whatsapp', $unit->whatsapp ?? '') }}" placeholder="+91 … (optional)" class="cn-input">
            </div>
            <label class="flex items-center gap-3 cursor-pointer select-none self-end pb-2">
                <input type="checkbox" name="show_phone" value="1" class="w-4 h-4 accent-emerald-600" @checked(old('show_phone', $unit->show_phone ?? true))>
                <span class="text-[13px] font-semibold text-slate-700 dark:text-slate-300">Phone number website pe public dikhao</span>
            </label>
        </div>
    </section>

    {{-- 4. Photos --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-600 grid place-items-center">🖼</span>
            Banner Photo &amp; Logo
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-2">Banner Photo (16:9 card header)</label>
                @if(!empty($unit->image_path))<img src="{{ asset('storage/' . $unit->image_path) }}" alt="" class="w-full h-28 rounded-xl object-cover border border-slate-200 dark:border-white/10 mb-2">@endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">JPG / PNG / WEBP, max 4 MB.</p>
                @if(!empty($unit->image_path))
                    <label class="flex items-center gap-2 mt-2 cursor-pointer"><input type="checkbox" name="remove_image" value="1" class="w-4 h-4 accent-rose-500"><span class="text-[12px] font-semibold text-rose-500">Current banner hata do</span></label>
                @endif
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-2">Hospital Logo (optional)</label>
                @if(!empty($unit->logo_path))<img src="{{ asset('storage/' . $unit->logo_path) }}" alt="" class="w-20 h-20 rounded-xl object-contain bg-white border border-slate-200 mb-2">@endif
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="cn-input">
                <p class="text-[11px] text-slate-400 mt-1">Square logo, max 2 MB.</p>
                @if(!empty($unit->logo_path))
                    <label class="flex items-center gap-2 mt-2 cursor-pointer"><input type="checkbox" name="remove_logo" value="1" class="w-4 h-4 accent-rose-500"><span class="text-[12px] font-semibold text-rose-500">Current logo hata do</span></label>
                @endif
            </div>
        </div>
    </section>

    {{-- 5. Visibility --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">👁</span>
            Website Visibility
        </h3>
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

    {{-- 6. Live card preview --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-slate-500/15 text-slate-500 grid place-items-center">✦</span>
            Live Homepage Card Preview
        </h3>
        <p class="text-[11.5px] text-slate-400 mt-1">Jaise hi tum type karoge, website ka naya premium card aise dikhega.</p>
        <div class="mt-4 max-w-[350px] rounded-[22px] overflow-hidden border border-amber-400/25 bg-[#0e1633] text-[#f4f0e7] shadow-xl" id="cnPreview">
            <div class="h-[150px] bg-gradient-to-br from-amber-400/20 to-emerald-500/20 relative overflow-hidden" id="cnPrevPhotoWrap">
                <span class="absolute top-3 left-3 text-[9px] font-extrabold uppercase tracking-widest text-[#0e1633] bg-gradient-to-r from-amber-300 to-amber-500 px-2.5 py-1 rounded-full" id="cnPrevType">Hospital</span>
                <span class="absolute top-3 right-3 text-[9px] font-extrabold text-emerald-200 bg-emerald-600/40 border border-emerald-400/40 px-2 py-1 rounded-full">✓ Empanelled</span>
                <img id="cnPrevPhoto" src="{{ !empty($unit->image_path) ? asset('storage/' . $unit->image_path) : '' }}" alt="" class="w-full h-full object-cover {{ !empty($unit->image_path) ? '' : 'hidden' }}">
                <div id="cnPrevMonogram" class="w-full h-full grid place-items-center font-extrabold text-5xl text-amber-300/30 {{ !empty($unit->image_path) ? 'hidden' : '' }}">HF</div>
            </div>
            <div class="p-4">
                <div class="text-[10px] font-bold text-[#f4f0e7]/60" id="cnPrevLoc">Location</div>
                <h4 class="font-extrabold text-[16px] mt-1 leading-tight" id="cnPrevName">Hospital / Nursing Home Name</h4>
                <p class="text-[12px] font-bold text-amber-300 mt-1.5" id="cnPrevBenefits"></p>
                <div class="flex flex-wrap gap-1.5 mt-3" id="cnPrevTags"></div>
                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-[11px] font-extrabold text-amber-300">
                    <span>View full details</span><span>→</span>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var labels = @json($cnModel::TYPE_LABELS);
    function val(n) { var el = document.querySelector('[name="' + n + '"]:not([type="checkbox"])'); return el ? el.value.trim() : ''; }
    function txt(id, s) { var el = document.getElementById(id); if (el) el.textContent = s; }
    function update() {
        var name = val('name') || 'Hospital / Nursing Home Name';
        txt('cnPrevName', name);
        txt('cnPrevType', labels[val('type')] || 'Hospital');
        txt('cnPrevLoc', [val('area') || 'Area', val('district') || 'District'].join(' · '));
        txt('cnPrevBenefits', val('benefits'));
        txt('cnPrevMonogram', name.split(/\s+/).slice(0, 2).map(function (w) { return w.charAt(0); }).join('').toUpperCase() || 'HF');
        var tags = document.getElementById('cnPrevTags');
        if (tags) {
            var checked = Array.prototype.slice.call(document.querySelectorAll('input[name="specialties[]"]:checked'))
                .map(function (c) { return c.value; }).slice(0, 2);
            tags.innerHTML = checked.map(function (t) {
                return '<span class="text-[9.5px] font-bold px-2 py-0.5 rounded-full bg-white/10 text-[#f4f0e7]/80 border border-white/15">' + t.replace(/[<>&]/g, '') + '</span>';
            }).join('');
        }
        var img = document.getElementById('cnPrevPhoto');
        var mono = document.getElementById('cnPrevMonogram');
        var file = document.querySelector('[name="image"]');
        if (file && file.files && file.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                if (img) { img.src = e.target.result; img.classList.remove('hidden'); }
                if (mono) mono.classList.add('hidden');
            };
            reader.readAsDataURL(file.files[0]);
        }
    }
    document.querySelectorAll('input, select, textarea').forEach(function (el) {
        el.addEventListener('input', update);
        el.addEventListener('change', update);
    });
    update();
})();
</script>
