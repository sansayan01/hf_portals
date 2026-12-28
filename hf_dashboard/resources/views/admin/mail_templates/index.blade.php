@extends('layouts.app')

@section('title', 'Mail Templates')
@section('header_title', 'Mail Templates')

@section('content')
    <div class="p-6 max-w-6xl mx-auto h-full pb-20">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <p class="text-sm text-slate-500 dark:text-slate-400 font-semibold max-w-2xl">
                Ye saare system mails hain jo dashboard se khud jaate hain. Subject aur body yahi se badal sakte ho —
                save karte hi agle mail par naya design lagega. Body khali chhodne par code wala default design hi jayega.
            </p>
            <a href="{{ route('admin.mail-logs.index') }}"
                class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white font-black text-xs uppercase tracking-wide">Back to Mail Logs</a>
        </div>

        <div class="space-y-5">
            @foreach ($templates as $template)
                <div class="bg-white dark:bg-darkcard rounded-3xl shadow-xl p-6 border border-slate-200 dark:border-white/5">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-800 dark:text-white">{{ $template['label'] }}</h3>
                            <p class="text-xs text-slate-400 font-semibold">Default view: <code>{{ $template['view'] }}.blade.php</code>
                                @if (!empty($template['note'])) &middot; {{ $template['note'] }} @endif
                                &middot; Sender: {{ $template['routing_mailer'] ? $template['routing_mailer'] : 'Default account' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($template['has_override'])
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 text-[11px] font-black uppercase tracking-wide">Custom (dashboard)</span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-slate-300 text-[11px] font-black uppercase tracking-wide">Default (code)</span>
                            @endif
                            <a href="{{ route('admin.mail-logs.templates.preview', $template['purpose']) }}" target="_blank" rel="noopener"
                                class="px-3 py-1.5 rounded-lg bg-accent text-white text-xs font-black uppercase tracking-wide hover:opacity-90">Preview</a>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.mail-logs.templates.update', $template['purpose']) }}">
                        @csrf
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1.5">Subject Template</label>
                        <input type="text" name="subject_template" value="{{ $template['subject_template'] }}" maxlength="255"
                            placeholder="Khali = default subject. Variables: {name} {email} {employee_id} {amount} {receipt}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold text-sm mb-4">

                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1.5">Body Template (HTML / Blade)</label>
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            @foreach ($template['variables'] as $variable)
                                <code class="px-2 py-0.5 rounded bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-slate-300 text-[11px] font-bold">{{ $variable }}</code>
                            @endforeach
                        </div>
                        <textarea name="body_template" rows="10" spellcheck="false"
                            placeholder="Khali chhodne par code wala default design ({{ $template['view'] }}) hi jayega. Custom likhne ke liye upar wale variables use karo — jaise @{{ $name }}."
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-mono text-xs leading-relaxed">{{ $template['body'] }}</textarea>

                        @if ($template['has_override'])
                            <p class="text-[11px] text-slate-400 mt-2 font-semibold">
                                Last edited by {{ $template['updated_by'] ?? '—' }} at {{ $template['updated_at']?->format('d M Y, h:i A') }}
                            </p>
                        @endif

                        <div class="flex flex-wrap gap-2 mt-4">
                            <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-accent text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Save Template</button>
                        </div>
                    </form>

                    @if ($template['has_override'] || $template['subject_template'])
                        <form method="POST" action="{{ route('admin.mail-logs.templates.restore', $template['purpose']) }}" class="mt-2"
                            onsubmit="return confirm('Default template restore karein? Custom subject/body hat jayega.')">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-white text-xs font-black uppercase tracking-wide">Restore Default</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="text-xs text-slate-400 mt-5">
            Note: Password Reset wala mail Laravel ke default system se jata hai — wo is list me nahi hai, Mail Logs me uska record dikhega.
            Compose page par tum jo apne templates save karte ho, wo alag hain aur Compose page par milte hain.
        </p>
    </div>
@endsection
