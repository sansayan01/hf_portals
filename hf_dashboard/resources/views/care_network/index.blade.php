@extends('layouts.app')

@section('header_title', 'Care Network')

@section('css')
<style>
    .cn-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,.04), 0 6px 16px rgba(0,0,0,.03); }
    .dark .cn-card { background:#1a1f2e; border-color:rgba(255,255,255,.06); box-shadow:0 1px 3px rgba(0,0,0,.25), 0 8px 24px rgba(0,0,0,.2); }
    .cn-input { width:100%; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; background:#fff; font-size:13px; color:#0f172a; outline:none; transition:border-color .2s, box-shadow .2s; }
    .cn-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.15); }
    .dark .cn-input { background:#121826; border-color:rgba(255,255,255,.1); color:#e2e8f0; }
    .cn-btn { display:inline-flex; align-items:center; gap:6px; padding:9px 16px; border-radius:10px; font-size:12.5px; font-weight:700; transition:all .2s; cursor:pointer; border:none; }
    .cn-btn-primary { background:linear-gradient(135deg,#059669,#065f46); color:#fff; box-shadow:0 4px 12px rgba(5,150,105,.3); }
    .cn-btn-primary:hover { transform:translateY(-1px); box-shadow:0 6px 18px rgba(5,150,105,.4); }
    .cn-btn-ghost { background:transparent; color:#64748b; border:1px solid #e2e8f0; text-decoration:none; }
    .dark .cn-btn-ghost { border-color:rgba(255,255,255,.12); color:#94a3b8; }
    .cn-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:800; letter-spacing:.04em; padding:3px 9px; border-radius:999px; }
    .cn-row:hover { background:rgba(5,150,105,.04); }
    .dark .cn-row:hover { background:rgba(5,150,105,.08); }
    .cn-toggle { position:relative; width:40px; height:22px; border-radius:999px; background:#cbd5e1; transition:background .25s; cursor:pointer; flex-shrink:0; border:none; }
    .cn-toggle.on { background:#059669; }
    .dark .cn-toggle { background:#334155; }
    .dark .cn-toggle.on { background:#059669; }
    .cn-toggle::after { content:""; position:absolute; top:3px; left:3px; width:16px; height:16px; border-radius:50%; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.3); transition:transform .25s; }
    .cn-toggle.on::after { transform:translateX(18px); }
    .cn-thumb { width:52px; height:52px; border-radius:12px; object-fit:cover; background:#f1f5f9; border:1px solid #e2e8f0; flex-shrink:0; }
    .dark .cn-thumb { background:#1e293b; border-color:rgba(255,255,255,.08); }
    .cn-icon-btn { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:9px; transition:all .2s; cursor:pointer; border:1px solid transparent; background:transparent; }
    .cn-icon-btn:hover { background:rgba(100,116,139,.12); }
</style>
@endsection

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">HF Care Network</h1>
            <p class="text-[13px] text-slate-500 dark:text-slate-400 mt-1">Empanelled hospitals &amp; nursing homes shown on <span class="font-bold text-emerald-600 dark:text-emerald-400">hforg.in</span>. Changes go live on the website instantly.</p>
        </div>
        @if(auth()->user()->hasPermission('care_network.manage'))
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('care-network.create') }}" class="cn-btn cn-btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Add Hospital / Unit
                </a>
            </div>
        @endif
    </div>

    {{-- Section tabs (Partner Leads lives inside Care Network, no separate sidebar item) --}}
    <div class="flex flex-wrap items-center gap-1 border-b border-slate-200 dark:border-white/10">
        <a href="{{ route('care-network.index') }}" class="px-4 py-2.5 text-[13px] font-extrabold border-b-2 border-emerald-500 text-emerald-700 dark:text-emerald-300 inline-flex items-center gap-2">
            Care Units
            <span class="bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $stats['total'] }}</span>
        </a>
        @if(auth()->user()->hasPermission('care_network.manage'))
            @php($pendingCareLeads = \App\Models\CareNetworkLead::where('status', 'new')->count())
            <a href="{{ route('care-network.leads') }}" class="px-4 py-2.5 text-[13px] font-extrabold border-b-2 border-transparent text-slate-500 dark:text-slate-400 hover:text-emerald-700 dark:hover:text-emerald-300 inline-flex items-center gap-2 transition">
                Partner Leads
                @if($pendingCareLeads > 0)<span class="bg-amber-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ $pendingCareLeads }}</span>@endif
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 px-4 py-3 text-[13px] font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="cn-card p-4">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Units</div>
            <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="cn-card p-4">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active (Live)</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['active'] }}</div>
        </div>
        <div class="cn-card p-4">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Homepage Featured</div>
            <div class="text-2xl font-extrabold text-amber-500 mt-1">{{ $stats['featured'] }}</div>
        </div>
        <div class="cn-card p-4">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Districts Covered</div>
            <div class="text-2xl font-extrabold text-sky-600 mt-1">{{ $stats['districts'] }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('care-network.index') }}" class="cn-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, area, address…" class="cn-input lg:col-span-2">
            <select name="district" class="cn-input">
                <option value="">All Districts</option>
                @foreach($districts as $d)
                    <option value="{{ $d }}" @selected(request('district') === $d)>{{ $d }}</option>
                @endforeach
            </select>
            <select name="type" class="cn-input">
                <option value="">All Types</option>
                @foreach(\App\Models\CareNetworkUnit::TYPE_LABELS as $val => $label)
                    <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <select name="status" class="cn-input">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <button type="submit" class="cn-btn cn-btn-primary shrink-0">Filter</button>
            </div>
        </div>
        @if(request()->hasAny(['search','district','type','status']))
            <a href="{{ route('care-network.index') }}" class="inline-block mt-3 text-[12px] font-bold text-rose-500 hover:underline">Clear all filters ×</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="cn-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px]">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100 dark:border-white/[0.06]">
                        <th class="px-4 py-3 font-bold">Hospital / Unit</th>
                        <th class="px-4 py-3 font-bold">Type &amp; Location</th>
                        <th class="px-4 py-3 font-bold">Contact</th>
                        <th class="px-4 py-3 font-bold text-center">Featured</th>
                        <th class="px-4 py-3 font-bold text-center">Live on Website</th>
                        <th class="px-4 py-3 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                        <tr class="cn-row border-b border-slate-100 dark:border-white/[0.06] transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($unit->image_url)
                                        <img src="{{ $unit->image_url }}" alt="" class="cn-thumb">
                                    @else
                                        <div class="cn-thumb grid place-items-center text-emerald-600">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M5 10h10M15 9h4a2 2 0 012 2v10M9 9h2m-2 4h2m-2 4h2"/></svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-bold text-[13.5px] text-slate-900 dark:text-white truncate max-w-[260px]">{{ $unit->name }}</div>
                                        <div class="text-[11.5px] text-slate-400 truncate max-w-[260px]">
                                            @if($unit->benefits) {{ $unit->benefits }} @else <span class="italic">No benefit line</span> @endif
                                        </div>
                                        <div class="text-[10.5px] text-slate-400 mt-0.5">Sort: {{ $unit->sort_order }} · {{ $unit->doctors_count ?? 0 }} doctors · by {{ $unit->creator?->profile?->full_name ?? $unit->creator?->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="cn-badge bg-sky-500/10 text-sky-600 dark:text-sky-300">{{ $unit->type_label }}</span>
                                <div class="text-[12px] text-slate-500 dark:text-slate-400 mt-1.5">
                                    {{ $unit->district ?: '—' }} @if($unit->area) · {{ $unit->area }} @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-[12.5px] text-slate-600 dark:text-slate-300">
                                @if($unit->phone)
                                    <div class="font-semibold">{{ $unit->phone }}</div>
                                    <div class="text-[11px] {{ $unit->show_phone ? 'text-emerald-600' : 'text-amber-500' }}">{{ $unit->show_phone ? 'Public on website' : 'Hidden from website' }}</div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(auth()->user()->hasPermission('care_network.manage'))
                                    <form method="POST" action="{{ route('care-network.toggle', $unit) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="field" value="is_featured">
                                        <button type="submit" class="cn-toggle {{ $unit->is_featured ? 'on' : '' }}" title="Toggle homepage featured"></button>
                                    </form>
                                @else
                                    <span class="cn-badge {{ $unit->is_featured ? 'bg-amber-500/15 text-amber-600' : 'bg-slate-500/10 text-slate-400' }}">{{ $unit->is_featured ? 'Featured' : '—' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(auth()->user()->hasPermission('care_network.manage'))
                                    <form method="POST" action="{{ route('care-network.toggle', $unit) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="field" value="is_active">
                                        <button type="submit" class="cn-toggle {{ $unit->is_active ? 'on' : '' }}" title="Toggle live on website"></button>
                                    </form>
                                @else
                                    <span class="cn-badge {{ $unit->is_active ? 'bg-emerald-500/15 text-emerald-600' : 'bg-rose-500/15 text-rose-500' }}">{{ $unit->is_active ? 'Live' : 'Hidden' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="https://hforg.in/care-network" target="_blank" rel="noopener" class="cn-icon-btn text-slate-400 hover:text-emerald-600" title="View on website">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    @if(auth()->user()->hasPermission('care_network.manage'))
                                        <a href="{{ route('care-network.edit', $unit) }}" class="cn-icon-btn text-slate-400 hover:text-sky-600" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('care-network.destroy', $unit) }}" class="inline" onsubmit="return confirm('Remove {{ addslashes($unit->name) }} from the Care Network? This cannot be undone.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="cn-icon-btn text-slate-400 hover:text-rose-500" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-14 text-center">
                                <svg class="w-12 h-12 mx-auto text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21h18M5 21V7a2 2 0 012-2h6a2 2 0 012 2v14M5 10h10M15 9h4a2 2 0 012 2v10M9 9h2m-2 4h2m-2 4h2"/></svg>
                                <div class="font-bold text-slate-500 dark:text-slate-400 mt-3">No hospitals added yet</div>
                                <p class="text-[12.5px] text-slate-400 mt-1">Add your first Care Network hospital — it will appear on <b>hforg.in/care-network</b> instantly.</p>
                                @if(auth()->user()->hasPermission('care_network.manage'))
                                    <a href="{{ route('care-network.create') }}" class="cn-btn cn-btn-primary mt-4">Add Hospital / Unit</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($units->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-white/[0.06]">{{ $units->links() }}</div>
        @endif
    </div>

    <p class="text-[12px] text-slate-400">Tip: <b>Featured</b> hospitals show in the homepage highlighted section. <b>Live on Website</b> off karne se unit website se turant hat jata hai (data safe rahega).</p>
</div>
@endsection
