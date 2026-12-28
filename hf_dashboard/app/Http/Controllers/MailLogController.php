<?php

namespace App\Http\Controllers;

use App\Models\MailAccount;
use App\Models\MailLog;
use App\Models\MailSetting;
use App\Models\MailTemplate;
use App\Models\User;
use App\Services\DashboardMailer;
use App\Services\HostingerMailSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MailLogController extends Controller
{
    /**
     * Mailer options shown in routing/compose dropdowns.
     * Keys are mailer names; empty string means the default mailer.
     */
    public static function mailerOptions(): array
    {
        $options = [];
        foreach (DashboardMailer::sendableAccounts() as $key => $account) {
            $options[$key] = $account['label'] . ' (' . $account['address'] . ')';
        }

        return $options;
    }

    public function index(Request $request)
    {
        $this->ensureSuperAdmin();

        $query = MailLog::query()->with(['relatedUser.profile', 'senderUser.profile']);

        if ($request->filled('status') && in_array($request->input('status'), ['sent', 'failed', 'queued'], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('account')) {
            $query->where('from_address', $request->input('account'));
        }

        if ($request->filled('purpose')) {
            $query->where('purpose', $request->input('purpose'));
        }

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('subject', 'like', '%' . $q . '%')
                    ->orWhere('to_recipients', 'like', '%' . $q . '%')
                    ->orWhere('from_address', 'like', '%' . $q . '%');
            });
        }

        $logs = $query->latest('id')->paginate(25)->withQueryString();

        $today = now()->toDateString();
        $stats = [
            'sent_today' => MailLog::where('status', 'sent')->whereDate('created_at', $today)->count(),
            'failed_today' => MailLog::where('status', 'failed')->whereDate('created_at', $today)->count(),
            'failed_total' => MailLog::where('status', 'failed')->count(),
            'total' => MailLog::count(),
        ];

        $accountsToday = MailLog::where('status', 'sent')
            ->whereDate('created_at', $today)
            ->selectRaw('from_address, COUNT(*) as c')
            ->groupBy('from_address')
            ->pluck('c', 'from_address');

        $accounts = MailLog::whereNotNull('from_address')
            ->distinct()
            ->orderBy('from_address')
            ->pluck('from_address');

        $purposes = MailLog::whereNotNull('purpose')
            ->distinct()
            ->orderBy('purpose')
            ->pluck('purpose');

        // Current sender routing + subject templates per purpose
        $routes = [];
        $subjectTemplates = [];
        $hasSettings = Schema::hasTable('mail_settings');
        foreach (MailLog::ROUTABLE_PURPOSES as $purpose) {
            $routes[$purpose] = $hasSettings ? (MailSetting::getValue('route.' . $purpose) ?? '') : '';
            $subjectTemplates[$purpose] = $hasSettings ? (MailSetting::getValue('subject.' . $purpose) ?? '') : '';
        }

        // Recent failed queue jobs (for retry management)
        $failedJobs = Schema::hasTable('failed_jobs')
            ? DB::table('failed_jobs')->orderByDesc('id')->limit(10)->get()
            : collect();

        $mailerOptions = self::mailerOptions();

        $mailAccounts = Schema::hasTable('mail_accounts')
            ? MailAccount::orderBy('address')->get()
            : collect();
        $sendableAddresses = collect(DashboardMailer::sendableAccounts())->pluck('address')->all();
        $hostingerTokenSet = !empty(config('services.hostinger.token'));
        $hostingerMeta = [
            'plan' => $hasSettings ? MailSetting::getValue('hostinger_plan') : null,
            'expires' => $hasSettings ? MailSetting::getValue('hostinger_expires_at') : null,
            'domain' => $hasSettings ? MailSetting::getValue('hostinger_domain') : null,
            'last_sync' => $hasSettings ? MailSetting::getValue('hostinger_last_sync') : null,
        ];

        return view('admin.mail_logs.index', compact('logs', 'stats', 'accounts', 'purposes', 'routes', 'subjectTemplates', 'accountsToday', 'mailerOptions', 'failedJobs', 'mailAccounts', 'sendableAddresses', 'hostingerTokenSet', 'hostingerMeta'));
    }

    public function updateRouting(Request $request)
    {
        $this->ensureSuperAdmin();

        $rules = [];
        foreach (MailLog::ROUTABLE_PURPOSES as $purpose) {
            $rules['route_' . $purpose] = 'nullable|in:' . implode(',', array_keys(self::mailerOptions()));
            $rules['subject_' . $purpose] = 'nullable|string|max:255';
        }
        $validated = $request->validate($rules);

        foreach (MailLog::ROUTABLE_PURPOSES as $purpose) {
            MailSetting::setValue('route.' . $purpose, $validated['route_' . $purpose] ?? null);
            MailSetting::setValue('subject.' . $purpose, $validated['subject_' . $purpose] ?? null);
        }

        return back()->with('success', 'Mail routing updated. New mails will use the selected sender accounts and subjects.');
    }

    public function syncMailAccounts()
    {
        $this->ensureSuperAdmin();

        try {
            $result = app(HostingerMailSyncService::class)->sync();

            return back()->with('success', 'Hostinger se ' . $result['synced'] . ' mail accounts sync hue (' . $result['aliases'] . ' aliases mile).');
        } catch (\Throwable $e) {
            return back()->with('error', 'Hostinger sync failed: ' . str($e->getMessage())->limit(300));
        }
    }

    public function retryFailedJob($id)
    {
        $this->ensureSuperAdmin();

        try {
            $key = $this->failedJobKey($id);
            Artisan::call('queue:retry', ['id' => $key]);

            return back()->with('success', 'Failed job ' . $id . ' queued for retry.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Retry failed: ' . str($e->getMessage())->limit(300));
        }
    }

    public function forgetFailedJob($id)
    {
        $this->ensureSuperAdmin();

        try {
            $key = $this->failedJobKey($id);
            Artisan::call('queue:forget', ['id' => $key]);

            return back()->with('success', 'Failed job ' . $id . ' removed.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not remove failed job: ' . str($e->getMessage())->limit(300));
        }
    }

    /**
     * Laravel 11 queue commands look failed jobs up by uuid, while our
     * buttons pass the numeric id. Resolve either to the uuid key.
     */
    protected function failedJobKey($id): string
    {
        $job = DB::table('failed_jobs')
            ->where('id', $id)
            ->orWhere('uuid', $id)
            ->first();

        if (!$job) {
            throw new \RuntimeException('Failed job not found.');
        }

        return $job->uuid ?? $job->id;
    }

    public function compose()
    {
        $this->ensureSuperAdmin();

        $mailerOptions = self::mailerOptions();
        $users = User::with('profile')->latest('id')->limit(300)->get(['id', 'email']);
        $templates = MailTemplate::latest('id')->get();

        return view('admin.mail_logs.compose', compact('mailerOptions', 'users', 'templates'));
    }

    public function sendCompose(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'mailer' => 'nullable|in:' . implode(',', array_keys(self::mailerOptions())),
            'template_name' => 'nullable|string|max:100',
        ]);

        try {
            app(DashboardMailer::class)->sendRaw(
                $validated['to'],
                $validated['subject'],
                $validated['body'],
                $validated['mailer'] ?: null,
                'compose',
                auth()->id()
            );

            if (!empty($validated['template_name'])) {
                MailTemplate::updateOrCreate(
                    ['name' => $validated['template_name'], 'created_by' => auth()->id()],
                    ['subject' => $validated['subject'], 'body' => $validated['body']]
                );
            }

            return redirect()->route('admin.mail-logs.index')
                ->with('success', 'Mail sent successfully to ' . $validated['to'] . '.');
        } catch (\Throwable $e) {
            return back()->withInput()
                ->with('error', 'Mail failed: ' . str($e->getMessage())->limit(300));
        }
    }

    public function deleteTemplate(MailTemplate $mailTemplate)
    {
        $this->ensureSuperAdmin();

        $mailTemplate->delete();

        return back()->with('success', 'Template deleted.');
    }

    public function resend(MailLog $mailLog)
    {
        $this->ensureSuperAdmin();

        try {
            app(DashboardMailer::class)->resend($mailLog, auth()->user());
            $to = $mailLog->to_recipients[0]['address'] ?? 'recipient';

            return back()->with('success', 'Mail resent successfully to ' . $to . '.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Resend failed: ' . str($e->getMessage())->limit(300));
        }
    }

    protected function ensureSuperAdmin(): void
    {
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403);
        }
    }
}
