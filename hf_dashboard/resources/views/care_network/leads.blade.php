@extends('layouts.app')

@section('header_title', 'Care Partner Leads')

@section('css')
<style>
    .cl-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,.04), 0 6px 16px rgba(0,0,0,.03); }
    .dark .cl-card { background:#1a1f2e; border-color:rgba(255,255,255,.06); box-shadow:0 1px 3px rgba(0,0,0,.25), 0 8px 24px rgba(0,0,0,.2); }
    .cl-input { width:100%; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; background:#fff; font-size:13px; color:#0f172a; outline:none; }
    .cl-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.15); }
    .dark .cl-input { background:#121826; border-color:rgba(255,255,255,.1); color:#e2e8f0; }
    .cl-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 14px; border-radius:10px; font-size:12px; font-weight:700; transition:all .2s; cursor:pointer; border:1px solid transparent; text-decoration:none; }
    .cl-btn-primary { background:linear-gradient(135deg,#059669,#065f46); color:#fff; box-shadow:0 4px 12px rgba(5,150,105,.28); }
    .cl-btn-ghost { background:transparent; color:#64748b; border-color:#e2e8f0; }
    .dark .cl-btn-ghost { border-color:rgba(255,255,255,.12); color:#94a3b8; }
    .cl-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:800; letter-spacing:.04em; padding:3px 9px; border-radius:999px; }
</style>
@endsection

@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Care Partner Leads</h1>
            <p class="text-[13px] text-slate-500 dark:text-slate-400 mt-1">Hospitals &amp; nursing homes that applied via <span class="font-bold text-emerald-600 dark:text-emerald-400">hforg.in/care-network</span>. Empanel in one click.</p>
        </div>
        <a href="{{ route('care-network.create') }}" class="cl-btn cl-btn-primary">+ Add Hospital / Unit</a>
    </div>

    <div class="flex flex-wrap items-center gap-1 border-b border-slate-200 dark:border-white/10">
        <a href="{{ route('care-network.index') }}" class="px-4 py-2.5 text-[13px] font-extrabold border-b-2 border-transparent text-slate-500 dark:text-slate-400 hover:text-emerald-700 dark:hover:text-emerald-300 inline-flex items-center gap-2 transition">
            Care Units
            <span class="bg-slate-500/10 text-slate-500 text-[10px] font-black px-2 py-0.5 rounded-full">{{ \App\Models\CareNetworkUnit::count() }}</span>
        </a>
        <a href="{{ route('care-network.leads') }}" class="px-4 py-2.5 text-[13px] font-extrabold border-b-2 border-emerald-500 text-emerald-700 dark:text-emerald-300 inline-flex items-center gap-2">
            Partner Leads
            @if($stats['new'] > 0)<span class="bg-amber-500 text-white text-[10px] font-black px-2 py-0.5 rounded-full">{{ $stats['new'] }}</span>@endif
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 px-4 py-3 text-[13px] font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-600 px-4 py-3 text-[13px] font-semibold">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="cl-card p-4"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Requests</div><div class="text-2xl font-extrabold text-amber-500 mt-1">{{ $stats['new'] }}</div></div>
        <div class="cl-card p-4"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Contacted</div><div class="text-2xl font-extrabold text-sky-600 mt-1">{{ $stats['contacted'] }}</div></div>
        <div class="cl-card p-4"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Empanelled</div><div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['converted'] }}</div></div>
        <div class="cl-card p-4"><div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Leads</div><div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $stats['total'] }}</div></div>
    </div>

    <form method="GET" class="cl-card p-4 flex flex-wrap gap-3 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search hospital, contact, phone, district…" class="cl-input flex-1 min-w-[220px]">
        <select name="status" class="cl-input w-auto">
            <option value="">All Status</option>
            @foreach(\App\Models\CareNetworkLead::STATUS_LABELS as $val => $label)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="cl-btn cl-btn-primary">Filter</button>
        @if(request()->hasAny(['search','status']))<a href="{{ route('care-network.leads') }}" class="text-[12px] font-bold text-rose-500">Clear ×</a>@endif
    </form>

    <div class="cl-card overflow-hidden">
        @forelse($leads as $lead)
            <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-white/[0.06] last:border-0 flex flex-wrap items-start gap-4">
                <div class="flex-1 min-w-[240px]">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-extrabold text-[15px] text-slate-900 dark:text-white">{{ $lead->hospital_name }}</h3>
                        <span class="cl-badge bg-sky-500/10 text-sky-600 dark:text-sky-300">{{ \App\Models\CareNetworkUnit::TYPE_LABELS[$lead->type] ?? $lead->type }}</span>
                        @php
                            $badge = [
                                'new' => 'bg-amber-500/15 text-amber-600',
                                'contacted' => 'bg-sky-500/15 text-sky-600',
                                'converted' => 'bg-emerald-500/15 text-emerald-600',
                                'rejected' => 'bg-slate-500/15 text-slate-500',
                            ][$lead->status] ?? 'bg-slate-500/15 text-slate-500';
                        @endphp
                        <span class="cl-badge {{ $badge }}">{{ \App\Models\CareNetworkLead::STATUS_LABELS[$lead->status] ?? $lead->status }}</span>
                    </div>
                    <div class="text-[12.5px] text-slate-500 dark:text-slate-400 mt-1.5 flex flex-wrap gap-x-3 gap-y-1">
                        @if($lead->contact_person)<span>👤 {{ $lead->contact_person }}</span>@endif
                        <a href="tel:{{ preg_replace('/[^+\d]/','',$lead->phone) }}" class="font-bold text-emerald-600 hover:underline">📞 {{ $lead->phone }}</a>
                        @if($lead->email)<a href="mailto:{{ $lead->email }}" class="hover:underline">✉️ {{ $lead->email }}</a>@endif
                        @if($lead->district)<span>📍 {{ $lead->district }}@if($lead->area) · {{ $lead->area }}@endif</span>@endif
                    </div>
                    @if($lead->message)<p class="text-[12.5px] text-slate-500 dark:text-slate-400 mt-2 bg-slate-50 dark:bg-white/[0.04] rounded-lg p-2.5">{{ $lead->message }}</p>@endif
                    <div class="text-[11px] text-slate-400 mt-2">{{ $lead->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if($lead->converted_unit_id)
                        <a href="{{ route('care-network.edit', $lead->converted_unit_id) }}" class="cl-btn cl-btn-primary">View Empanelled Unit →</a>
                    @else
                        <form method="POST" action="{{ route('care-network.leads.convert', $lead) }}">
                            @csrf
                            <button type="submit" class="cl-btn cl-btn-primary" onclick="return confirm('Empanel &quot;{{ addslashes($lead->hospital_name) }}&quot; now? This creates a live Care Network unit.')">✓ Empanel Now</button>
                        </form>
                        @if($lead->status === 'new')
                            <form method="POST" action="{{ route('care-network.leads.status', $lead) }}">
                                @csrf <input type="hidden" name="status" value="contacted">
                                <button type="submit" class="cl-btn cl-btn-ghost">Mark Contacted</button>
                            </form>
                        @endif
                        @if($lead->status !== 'rejected')
                            <form method="POST" action="{{ route('care-network.leads.status', $lead) }}">
                                @csrf <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="cl-btn cl-btn-ghost">Close</button>
                            </form>
                        @endif
                    @endif
                    <form method="POST" action="{{ route('care-network.leads.destroy', $lead) }}" onsubmit="return confirm('Delete this lead permanently?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="cl-btn cl-btn-ghost hover:!text-rose-500">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-16 text-center text-slate-400 text-[13.5px]">No care partner leads yet. They will appear here when hospitals apply on <b>hforg.in/care-network</b>.</div>
        @endforelse
        @if($leads->hasPages())<div class="px-4 py-3 border-t border-slate-100 dark:border-white/[0.06]">{{ $leads->links() }}</div>@endif
    </div>
</div>
@endsection
