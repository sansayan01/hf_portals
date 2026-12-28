@extends('layouts.app')

@section('title', 'Compose Mail')
@section('header_title', 'Compose Mail')

@section('content')
    <div class="p-6 max-w-3xl mx-auto h-full pb-20">

        <div class="bg-white dark:bg-darkcard rounded-3xl shadow-xl p-8 border border-slate-200 dark:border-white/5">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-slate-800 dark:text-white">Compose Mail</h3>
                <p class="text-xs text-slate-400 mt-1">This mail will be recorded in Mail Logs with your name as the sender.</p>
            </div>

            <form action="{{ route('admin.mail-logs.send-compose') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Send From</label>
                    <select name="mailer" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold">
                        @foreach ($mailerOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Use Saved Template</label>
                    <select id="templatePicker" onchange="applyMailTemplate(this)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold">
                        <option value="">-- Choose a template (optional) --</option>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" data-subject="{{ $template->subject }}" data-body="{{ $template->body }}">{{ $template->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">To (Email)</label>
                    <input type="email" name="to" value="{{ old('to') }}" required placeholder="recipient@example.com"
                        list="mail-users"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold">
                    <datalist id="mail-users">
                        @foreach ($users as $user)
                            <option value="{{ $user->email }}" label="{{ $user->profile->full_name ?? '' }}"></option>
                        @endforeach
                    </datalist>
                    @error('to')
                        <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Subject</label>
                    <input type="text" name="subject" id="composeSubject" value="{{ old('subject') }}" required maxlength="255"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold">
                    @error('subject')
                        <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Message Body</label>
                    <textarea name="body" id="composeBody" rows="10" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p>
                    @enderror
                    <p class="text-[11px] text-slate-400 mt-1">Plain text mail. HTML formatting is not supported in compose.</p>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Save as Template (optional)</label>
                    <input type="text" name="template_name" value="{{ old('template_name') }}" maxlength="100" placeholder="Template name — after sending, this subject/body will be saved for reuse"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-bold">
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-accent text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Send Mail</button>
                    <a href="{{ route('admin.mail-logs.index') }}"
                        class="px-6 py-3 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white font-black text-sm uppercase tracking-wider">Back to Mail Logs</a>
                </div>
            </form>
        </div>

        @if ($templates->isNotEmpty())
            <div class="bg-white dark:bg-darkcard rounded-3xl shadow-xl p-6 border border-slate-200 dark:border-white/5 mt-6">
                <h4 class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-300 mb-3">Saved Templates</h4>
                <div class="space-y-2">
                    @foreach ($templates as $template)
                        <div class="flex items-center justify-between gap-3 py-2 border-b border-slate-100 dark:border-white/5 last:border-0">
                            <div>
                                <p class="font-bold text-slate-700 dark:text-white text-sm">{{ $template->name }}</p>
                                <p class="text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($template->subject, 80) }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.mail-logs.templates.delete', $template) }}"
                                onsubmit="return confirm('Delete this template?')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-900/30 text-rose-500 text-xs font-black uppercase tracking-wide">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        function applyMailTemplate(select) {
            var option = select.options[select.selectedIndex];
            if (!option || !option.value) return;
            document.getElementById('composeSubject').value = option.getAttribute('data-subject') || '';
            document.getElementById('composeBody').value = option.getAttribute('data-body') || '';
        }
    </script>
@endsection
