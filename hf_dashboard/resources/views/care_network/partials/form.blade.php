{{--
    Care Network unit form (shared by create + edit).
    $unit  : CareNetworkUnit|null
    $districts: Collection of known district names (datalist)
--}}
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

    {{-- Basic info --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M5 10h10M9 9h2m-2 4h2"/></svg>
            </span>
            Hospital / Unit Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Hospital / Nursing Home Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required maxlength="150" value="{{ old('name', $unit->name ?? '') }}" placeholder="e.g. Sunrise Nursing Home" class="cn-input">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Type <span class="text-rose-500">*</span></label>
                <select name="type" required class="cn-input">
                    @foreach(\App\Models\CareNetworkUnit::TYPE_LABELS as $val => $label)
                        <option value="{{ $val }}" @selected(old('type', $unit->type ?? 'hospital') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Sort Order</label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $unit->sort_order ?? 0) }}" class="cn-input" title="Chhota number = pehle dikhega">
                <p class="text-[11px] text-slate-400 mt-1">Chhota number pehle dikhega (0 = sabse upar).</p>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">District</label>
                <input type="text" name="district" list="cn-districts" maxlength="80" value="{{ old('district', $unit->district ?? '') }}" placeholder="e.g. North 24 Parganas" class="cn-input">
                <datalist id="cn-districts">
                    @foreach($districts as $d)<option value="{{ $d }}">@endforeach
                </datalist>
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Area / Locality</label>
                <input type="text" name="area" maxlength="120" value="{{ old('area', $unit->area ?? '') }}" placeholder="e.g. Dumdum, Nagerbazar" class="cn-input">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Full Address</label>
                <textarea name="address" rows="2" maxlength="500" placeholder="Street, landmark, PIN…" class="cn-input resize-none">{{ old('address', $unit->address ?? '') }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Benefit Line (website pe dikhega)</label>
                <input type="text" name="benefits" maxlength="255" value="{{ old('benefits', $unit->benefits ?? '') }}" placeholder="e.g. Priority admission · OT assistance · Special concession for HF members" class="cn-input">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Description</label>
                <textarea name="description" rows="3" maxlength="1000" placeholder="Hospital ke baare mein chhoti jaankari (optional)…" class="cn-input resize-none">{{ old('description', $unit->description ?? '') }}</textarea>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-sky-500/15 text-sky-600 grid place-items-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </span>
            Contact Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Phone (Helpline / Reception)</label>
                <input type="text" name="phone" maxlength="30" value="{{ old('phone', $unit->phone ?? '') }}" placeholder="+91 …" class="cn-input">
            </div>
            <div>
                <label class="block text-[12px] font-bold text-slate-600 dark:text-slate-300 mb-1.5">Alternate Phone</label>
                <input type="text" name="phone_alt" maxlength="30" value="{{ old('phone_alt', $unit->phone_alt ?? '') }}" placeholder="Optional" class="cn-input">
            </div>
            <label class="sm:col-span-2 flex items-center gap-3 cursor-pointer select-none">
                <input type="checkbox" name="show_phone" value="1" class="w-4 h-4 accent-emerald-600" @checked(old('show_phone', $unit->show_phone ?? true))>
                <span class="text-[13px] font-semibold text-slate-700 dark:text-slate-300">Phone number website pe public dikhao</span>
            </label>
        </div>
    </section>

    {{-- Photo --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-violet-500/15 text-violet-600 grid place-items-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            Photo / Logo
        </h3>
        <div class="flex flex-wrap items-start gap-4 mt-5">
            @if(!empty($unit->image_path))
                <img src="{{ asset('storage/' . $unit->image_path) }}" alt="" class="w-28 h-20 rounded-xl object-cover border border-slate-200 dark:border-white/10">
            @endif
            <div class="flex-1 min-w-[220px]">
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="cn-input">
                <p class="text-[11.5px] text-slate-400 mt-1.5">JPG / PNG / WEBP, max 4 MB. Ye photo website ke card pe dikhegi.</p>
                @if(!empty($unit->image_path))
                    <label class="flex items-center gap-2 mt-3 cursor-pointer select-none">
                        <input type="checkbox" name="remove_image" value="1" class="w-4 h-4 accent-rose-500">
                        <span class="text-[12.5px] font-semibold text-rose-500">Current photo hata do</span>
                    </label>
                @endif
            </div>
        </div>
    </section>

    {{-- Visibility --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-600 grid place-items-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
            Website Visibility
        </h3>
        <div class="space-y-3 mt-5">
            <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-emerald-500/25 bg-emerald-500/[0.06] px-4 py-3">
                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 mt-0.5 accent-emerald-600" @checked(old('is_active', $unit->is_active ?? true))>
                <span>
                    <span class="block text-[13px] font-bold text-slate-800 dark:text-slate-100">Live on website</span>
                    <span class="block text-[11.5px] text-slate-500 dark:text-slate-400">ON rakho to ye hospital hforg.in/care-network pe dikhega. OFF = sirf dashboard mein rahega.</span>
                </span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer select-none rounded-xl border border-amber-500/25 bg-amber-500/[0.06] px-4 py-3">
                <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 mt-0.5 accent-amber-500" @checked(old('is_featured', $unit->is_featured ?? false))>
                <span>
                    <span class="block text-[13px] font-bold text-slate-800 dark:text-slate-100">Homepage featured</span>
                    <span class="block text-[11.5px] text-slate-500 dark:text-slate-400">ON rakho to ye unit homepage ke highlighted "HF Care Network" section mein dikhega (max 6 rakho).</span>
                </span>
            </label>
            @php($featuredUsed = $featuredCount ?? \App\Models\CareNetworkUnit::where('is_featured', true)->count())
            <p class="text-[11.5px] text-slate-400">Currently <b>{{ $featuredUsed }}/6</b> units featured on the homepage.</p>
        </div>
    </section>

    {{-- Live website card preview --}}
    <section class="cn-card p-5 sm:p-6">
        <h3 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
            <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-600 grid place-items-center">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
            Live Homepage Card Preview
        </h3>
        <p class="text-[11.5px] text-slate-400 mt-1">Jaise hi tum type karoge, website par card aise dikhega.</p>
        <div class="mt-4 max-w-[340px] rounded-[20px] overflow-hidden border border-amber-400/25 bg-[#0e1633] text-[#f4f0e7] shadow-xl" id="cnPreview">
            <div class="h-[104px] bg-gradient-to-br from-amber-400/20 to-emerald-500/20 grid place-items-center overflow-hidden" id="cnPrevPhotoWrap">
                <svg id="cnPrevIcon" class="w-10 h-10 text-amber-300/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M5 10h10M15 9h4a2 2 0 012 2v10M9 9h2m-2 4h2m-2 4h2"/></svg>
                <img id="cnPrevPhoto" src="{{ !empty($unit->image_path) ? asset('storage/' . $unit->image_path) : '' }}" alt="" class="w-full h-full object-cover hidden">
            </div>
            <div class="p-4">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[9px] font-extrabold uppercase tracking-widest text-[#0e1633] bg-gradient-to-r from-amber-300 to-amber-500 px-2 py-0.5 rounded-full" id="cnPrevType">Hospital</span>
                    <span class="text-[10px] font-bold text-[#f4f0e7]/70" id="cnPrevDistrict"></span>
                </div>
                <h4 class="font-extrabold text-[15px] mt-2 leading-tight" id="cnPrevName">Hospital / Nursing Home Name</h4>
                <p class="text-[12px] font-bold text-amber-300 mt-1" id="cnPrevBenefits"></p>
                <p class="text-[11px] text-[#f4f0e7]/60 mt-1" id="cnPrevArea"></p>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var labels = @json(\App\Models\CareNetworkUnit::TYPE_LABELS);
    function val(n) { var el = document.querySelector('[name="' + n + '"]'); return el ? el.value.trim() : ''; }
    function txt(id, s) { var el = document.getElementById(id); if (el) el.textContent = s; }
    function update() {
        txt('cnPrevName', val('name') || 'Hospital / Nursing Home Name');
        txt('cnPrevType', labels[val('type')] || 'Hospital');
        txt('cnPrevDistrict', val('district') ? '· ' + val('district') : '');
        txt('cnPrevBenefits', val('benefits'));
        txt('cnPrevArea', val('area'));
        var img = document.getElementById('cnPrevPhoto');
        var icon = document.getElementById('cnPrevIcon');
        var file = document.querySelector('[name="image"]');
        if (file && file.files && file.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                if (img) { img.src = e.target.result; img.classList.remove('hidden'); }
                if (icon) icon.classList.add('hidden');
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
