@extends('layouts.app')

@section('title', 'Mail Logs')
@section('header_title', 'Mail Logs')

@section('content')
    <div class="p-6 max-w-7xl mx-auto h-full pb-20">

        <div class="flex justify-end gap-2 mb-4">
            <a href="{{ route('admin.mail-logs.templates.index') }}"
                class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Mail Templates</a>
            <a href="{{ route('admin.mail-logs.compose') }}"
                class="px-5 py-2.5 rounded-xl bg-accent text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Compose Mail</a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5">
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-400">Sent Today</p>
                <p class="text-3xl font-black text-emerald-500 mt-1">{{ $stats['sent_today'] }}</p>
            </div>
            <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5">
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-400">Failed Today</p>
                <p class="text-3xl font-black text-rose-500 mt-1">{{ $stats['failed_today'] }}</p>
            </div>
            <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5">
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-400">Failed (Total)</p>
                <p class="text-3xl font-black text-slate-700 dark:text-white mt-1">{{ $stats['failed_total'] }}</p>
            </div>
            <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5">
                <p class="text-[11px] font-black uppercase tracking-widest text-slate-400">All Mails Logged</p>
                <p class="text-3xl font-black text-slate-700 dark:text-white mt-1">{{ $stats['total'] }}</p>
            </div>
        </div>

        @if ($accountsToday->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach ($accountsToday as $address => $count)
                    <span class="px-3 py-1.5 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 text-xs font-black">
                        {{ \App\Models\MailLog::accountLabel($address) }} ({{ $address }}): {{ $count }} today
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Hostinger mail accounts --}}
        <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-1">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-300">Mail Accounts (Hostinger)</h3>
                <form method="POST" action="{{ route('admin.mail-logs.accounts.sync') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-accent text-white text-xs font-black uppercase tracking-wide hover:opacity-90">Refresh from Hostinger</button>
                </form>
            </div>
            <p class="text-xs text-slate-400 mb-3">
                @if ($hostingerMeta['domain'])
                    Domain: {{ $hostingerMeta['domain'] }}
                    @if ($hostingerMeta['plan']) &middot; Plan: {{ $hostingerMeta['plan'] }} @endif
                    @if ($hostingerMeta['expires']) &middot; Expires: {{ \Illuminate\Support\Carbon::parse($hostingerMeta['expires'])->format('d M Y') }} @endif
                    @if ($hostingerMeta['last_sync']) &middot; Last synced: {{ $hostingerMeta['last_sync'] }} @endif
                @else
                    Account list is synced from Hostinger. Click Refresh to load all mailboxes.
                @endif
            </p>
            @unless ($hostingerTokenSet)
                <p class="text-xs font-bold text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/20 rounded-xl px-3 py-2 mb-3">
                    HOSTINGER_API_TOKEN server .env me set nahi hai — Refresh kaam nahi karega jab tak token server par lagaya na jaye.
                </p>
            @endunless
            @if ($mailAccounts->isEmpty())
                <p class="text-sm text-slate-400 font-semibold">No mail accounts synced yet. Click "Refresh from Hostinger" above.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[11px] uppercase tracking-widest text-slate-400">
                                <th class="py-2 pr-3 font-black">Email Address</th>
                                <th class="py-2 pr-3 font-black">Status</th>
                                <th class="py-2 pr-3 font-black">Sending</th>
                                <th class="py-2 pr-3 font-black">Storage</th>
                                <th class="py-2 pr-3 font-black">Messages</th>
                                <th class="py-2 font-black">Aliases</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mailAccounts as $account)
                                <tr class="border-t border-slate-100 dark:border-white/5">
                                    <td class="py-2 pr-3 font-bold text-slate-700 dark:text-white whitespace-nowrap">{{ $account->address }}</td>
                                    <td class="py-2 pr-3 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-300 text-[11px] font-black uppercase tracking-wide">{{ $account->status ?: 'active' }}</span>
                                    </td>
                                    <td class="py-2 pr-3 whitespace-nowrap">
                                        @if (in_array($account->address, $sendableAddresses, true))
                                            <span class="text-emerald-600 dark:text-emerald-300 font-black text-xs uppercase tracking-wide">Ready</span>
                                        @else
                                            <span class="text-amber-600 dark:text-amber-400 font-black text-xs uppercase tracking-wide">Password needed</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-3 whitespace-nowrap text-slate-500 dark:text-slate-300 font-semibold">
                                        {{ $account->storage_used >= 1024 ? round($account->storage_used / 1024, 1) . ' MB' : $account->storage_used . ' KB' }}
                                        / {{ $account->storage_quota >= 1024 ? round($account->storage_quota / 1024) . ' MB' : $account->storage_quota . ' KB' }}
                                    </td>
                                    <td class="py-2 pr-3 whitespace-nowrap text-slate-500 dark:text-slate-300 font-semibold">{{ $account->messages_used }} / {{ $account->messages_quota }}</td>
                                    <td class="py-2 text-slate-500 dark:text-slate-300 font-semibold">{{ $account->aliases_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Sender routing settings --}}
        <form method="POST" action="{{ route('admin.mail-logs.routing.update') }}"
            class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5 mb-6">
            @csrf
            <h3 class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-300 mb-1">Sender Routing</h3>
            <p class="text-xs text-slate-400 mb-4">Choose which mail account each mail type is sent from. Empty selection means the default account.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach (\App\Models\MailLog::ROUTABLE_PURPOSES as $purpose)
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-1.5">
                            {{ \App\Models\MailLog::purposeLabel($purpose) }}
                        </label>
                        <select name="route_{{ $purpose }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                            @foreach ($mailerOptions as $value => $label)
                                <option value="{{ $value }}" {{ ($routes[$purpose] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="subject_{{ $purpose }}" value="{{ $subjectTemplates[$purpose] ?? '' }}" maxlength="255"
                            placeholder="Subject template (empty = default). Variables: {name} {email} {employee_id} {amount} {receipt}"
                            class="w-full mt-2 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                    </div>
                @endforeach
            </div>
            <button type="submit"
                class="mt-4 px-5 py-2.5 rounded-xl bg-accent text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Save Routing</button>
        </form>

        {{-- Failed queue jobs --}}
        <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5 mb-6">
            <h3 class="text-sm font-black uppercase tracking-widest text-slate-500 dark:text-slate-300 mb-1">Failed Queue Jobs</h3>
            @if ($failedJobs->isEmpty())
                <p class="text-sm text-slate-400 font-semibold">No failed jobs. With queue retry, mails are automatically tried up to 3 times.</p>
            @else
                <div class="overflow-x-auto mt-2">
                    <table class="w-full text-sm">
                        <tbody>
                            @foreach ($failedJobs as $job)
                                <tr class="border-t border-slate-100 dark:border-white/5 align-top">
                                    <td class="py-2 pr-3 whitespace-nowrap font-bold text-slate-600 dark:text-slate-300">#{{ $job->id }}<br><span class="text-xs text-slate-400 font-semibold">{{ $job->failed_at }}</span></td>
                                    <td class="py-2 pr-3 text-slate-500 dark:text-slate-400">
                                        @php $payload = json_decode($job->payload ?? '', true); @endphp
                                        {{ $payload['displayName'] ?? $job->queue ?? '' }}
                                        <details class="mt-1">
                                            <summary class="text-xs font-bold text-rose-500 cursor-pointer">Error</summary>
                                            <pre class="mt-1 text-[11px] whitespace-pre-wrap text-rose-400 max-w-xl">{{ \Illuminate\Support\Str::limit($job->exception, 600) }}</pre>
                                        </details>
                                    </td>
                                    <td class="py-2 whitespace-nowrap">
                                        <form method="POST" action="{{ route('admin.mail-logs.failed-jobs.retry', $job->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-accent text-white text-xs font-black uppercase tracking-wide hover:opacity-90">Retry</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.mail-logs.failed-jobs.forget', $job->id) }}" class="inline"
                                            onsubmit="return confirm('Remove this failed job permanently?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-white text-xs font-black uppercase tracking-wide">Forget</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.mail-logs.index') }}"
            class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 p-5 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search email or subject..."
                    class="md:col-span-2 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                <select name="status"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                    <option value="">All Status</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="queued" {{ request('status') === 'queued' ? 'selected' : '' }}>Queued</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
                <select name="account"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                    <option value="">All Sender Accounts</option>
                    @foreach ($accounts as $account)
                        <option value="{{ $account }}" {{ request('account') === $account ? 'selected' : '' }}>
                            {{ \App\Models\MailLog::accountLabel($account) }} ({{ $account }})
                        </option>
                    @endforeach
                </select>
                <select name="purpose"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/10 dark:bg-slate-800 dark:text-white font-semibold text-sm">
                    <option value="">All Mail Types</option>
                    @foreach ($purposes as $purpose)
                        <option value="{{ $purpose }}" {{ request('purpose') === $purpose ? 'selected' : '' }}>
                            {{ \App\Models\MailLog::purposeLabel($purpose) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 mt-3">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-accent text-white font-black text-sm uppercase tracking-wider hover:opacity-90">Filter</button>
                <a href="{{ route('admin.mail-logs.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white font-black text-sm uppercase tracking-wider">Clear</a>
            </div>
        </form>

        {{-- Table --}}
        <div class="bg-white dark:bg-darkcard rounded-2xl shadow-lg border border-slate-200 dark:border-white/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-white/5 text-left text-[11px] uppercase tracking-widest text-slate-400">
                            <th class="px-4 py-3 font-black whitespace-nowrap">Date &amp; Time</th>
                            <th class="px-4 py-3 font-black whitespace-nowrap">Mail Type</th>
                            <th class="px-4 py-3 font-black whitespace-nowrap">From</th>
                            <th class="px-4 py-3 font-black whitespace-nowrap">To</th>
                            <th class="px-4 py-3 font-black">Subject</th>
                            <th class="px-4 py-3 font-black whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 font-black whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr class="border-t border-slate-100 dark:border-white/5 align-top">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-500 dark:text-slate-300 font-semibold">
                                    {{ $log->created_at?->format('d M Y, h:i A') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300 text-[11px] font-black uppercase tracking-wide">
                                        {{ \App\Models\MailLog::purposeLabel($log->purpose) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="font-bold text-slate-700 dark:text-white">{{ $log->from_label ?: \App\Models\MailLog::accountLabel($log->from_address) }}</span><br>
                                    <span class="text-xs text-slate-400">{{ $log->from_address }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @foreach ($log->to_recipients ?? [] as $recipient)
                                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $recipient['address'] ?? '' }}</span>
                                        @if (!empty($recipient['name']))
                                            <span class="text-xs text-slate-400">({{ $recipient['name'] }})</span>
                                        @endif
                                        <br>
                                    @endforeach
                                    @if ($log->relatedUser)
                                        <span class="text-xs text-slate-400">Member: {{ $log->relatedUser->profile->full_name ?? $log->relatedUser->email }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                    {{ \Illuminate\Support\Str::limit($log->subject, 70) }}
                                    @if ($log->error_message)
                                        <details class="mt-1">
                                            <summary class="text-xs font-bold text-rose-500 cursor-pointer">Error details</summary>
                                            <pre class="mt-1 text-[11px] whitespace-pre-wrap text-rose-400 max-w-md">{{ $log->error_message }}</pre>
                                        </details>
                                    @endif
                                    @if ($log->meta)
                                        <details class="mt-1">
                                            <summary class="text-xs font-bold text-slate-400 cursor-pointer">Meta</summary>
                                            <pre class="mt-1 text-[11px] whitespace-pre-wrap text-slate-400 max-w-md">{{ json_encode($log->meta, JSON_PRETTY_PRINT) }}</pre>
                                        </details>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($log->status === 'sent')
                                        <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-300 text-[11px] font-black uppercase tracking-wide">Sent</span>
                                    @elseif ($log->status === 'queued')
                                        <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-300 text-[11px] font-black uppercase tracking-wide">Queued</span>
                                    @else
                                        <span class="inline-block px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-300 text-[11px] font-black uppercase tracking-wide">Failed</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if (in_array($log->purpose, ['donation_receipt', 'user_approved', 'offer_letter', 'offer_letter_to_upline', 'public_donation_receipt', 'public_membership_card']))
                                        <form method="POST" action="{{ route('admin.mail-logs.resend', $log) }}"
                                            onsubmit="return confirm('Resend this mail to {{ $log->to_recipients[0]['address'] ?? 'the recipient' }}?')">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-accent text-white text-xs font-black uppercase tracking-wide hover:opacity-90">Resend</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-300 dark:text-slate-500" title="Resend not supported for this mail type">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400 font-semibold">
                                    No mails found. Mails sent from now on will appear here.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-slate-100 dark:border-white/5">
                {{ $logs->links() }}
            </div>
        </div>

        <p class="text-xs text-slate-400 mt-4">
            Note: "Sent" means the mail server accepted the mail. Delivery to inbox/spam depends on the recipient's mailbox.
        </p>
    </div>
@endsection
