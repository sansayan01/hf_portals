@extends('layouts.app')

@section('header_title', 'Edit Care Network Unit')

@section('css')
<style>
    .cn-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,.04), 0 6px 16px rgba(0,0,0,.03); }
    .dark .cn-card { background:#1a1f2e; border-color:rgba(255,255,255,.06); box-shadow:0 1px 3px rgba(0,0,0,.25), 0 8px 24px rgba(0,0,0,.2); }
    .cn-input { width:100%; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; background:#fff; font-size:13px; color:#0f172a; outline:none; transition:border-color .2s, box-shadow .2s; }
    .cn-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.15); }
    .dark .cn-input { background:#121826; border-color:rgba(255,255,255,.1); color:#e2e8f0; }
    .cn-btn { display:inline-flex; align-items:center; gap:6px; padding:10px 18px; border-radius:10px; font-size:13px; font-weight:700; transition:all .2s; cursor:pointer; border:none; text-decoration:none; }
    .cn-btn-primary { background:linear-gradient(135deg,#059669,#065f46); color:#fff; box-shadow:0 4px 12px rgba(5,150,105,.3); }
    .cn-btn-primary:hover { transform:translateY(-1px); }
    .cn-btn-ghost { background:transparent; color:#64748b; border:1px solid #e2e8f0; }
    .dark .cn-btn-ghost { border-color:rgba(255,255,255,.12); color:#94a3b8; }
    .cn-btn-danger { background:rgba(244,63,94,.1); color:#e11d48; border:1px solid rgba(244,63,94,.3); }
</style>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Edit: {{ $unit->name }}</h1>
        <p class="text-[13px] text-slate-500 dark:text-slate-400 mt-1">Changes turant hforg.in/care-network pe reflect honge.</p>
    </div>

    <form method="POST" action="{{ route('care-network.update', $unit) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('care_network.partials.form', ['unit' => $unit])
        <div class="flex flex-wrap items-center gap-3 mt-5">
            <button type="submit" class="cn-btn cn-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                Save Changes
            </button>
            <a href="{{ route('care-network.index') }}" class="cn-btn cn-btn-ghost">Back to list</a>
            <form method="POST" action="{{ route('care-network.destroy', $unit) }}" class="ml-auto" onsubmit="return confirm('Remove this unit permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="cn-btn cn-btn-danger">Delete Unit</button>
            </form>
        </div>
    </form>
</div>
@endsection
