<?php

namespace App\Console\Commands;

use App\Models\MailLog;
use App\Models\User;
use App\Services\DashboardMailer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class MailRemindersCommand extends Command
{
    protected $signature = 'hf:mail-reminders {--mailer=} {--dry-run}';

    protected $description = 'Send payment/approval reminder mails for pending registrations (throttled to 1 per user per 3 days)';

    public function handle(DashboardMailer $mailer): int
    {
        $mailerOpt = $this->option('mailer') ?: null;
        $dryRun = (bool) $this->option('dry-run');

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        $pendingUsers = User::with(['profile', 'parent'])
            ->where('status', 'pending')
            ->where('created_at', '<=', now()->subDay())
            ->orderBy('created_at')
            ->limit(50)
            ->get();

        foreach ($pendingUsers as $user) {
            $name = $user->profile->full_name ?? 'Member';
            $needsPayment = (float) $user->joining_donation > 0
                && $user->payment_status !== 'completed';

            // 1) Payment reminder to the member
            if ($needsPayment && $user->email) {
                if ($this->recentlyReminded($user->email, $user->employee_id)) {
                    $skipped++;
                } else {
                    $subject = "Reminder: Complete your payment ({$user->employee_id}) - Humanity Foundation";
                    $body = "Hello {$name},\n\n"
                        . "This is a reminder to complete your joining donation payment to activate your "
                        . "Humanity Foundation registration.\n\n"
                        . "Name: {$name}\nID: {$user->employee_id}\nPayment reference: " . ($user->payment_reference ?: 'Not submitted yet') . "\n\n"
                        . "Please complete the payment and upload your payment details in the dashboard.\n"
                        . "If you have already paid, please ignore this mail.\n\n"
                        . "Login: " . url('/login') . "\n\n"
                        . "Humanity Foundation";

                    if ($dryRun) {
                        $this->line("[dry-run] payment reminder to {$user->email} for {$user->employee_id}");
                        $sent++;
                    } else {
                        try {
                            $mailer->sendRaw($user->email, $subject, $body, $mailerOpt, 'reminder', null);
                            $sent++;
                        } catch (\Throwable $e) {
                            $failed++;
                            Log::warning('Payment reminder mail failed for user ' . $user->id . ': ' . $e->getMessage());
                        }
                    }
                }
            }

            // 2) Approval reminder to the upline (parent)
            if ($user->parent && $user->parent->email && $user->created_at <= now()->subDays(2)) {
                if ($this->recentlyReminded($user->parent->email, $user->employee_id)) {
                    $skipped++;
                } else {
                    $subject = "Reminder: Approval pending for {$name} ({$user->employee_id})";
                    $body = "Hello,\n\n"
                        . "A team member's registration is pending your approval for more than 2 days.\n\n"
                        . "Name: {$name}\nID: {$user->employee_id}\n"
                        . "Payment status: " . ($user->payment_status ?: 'pending') . "\n\n"
                        . "Please review and approve from the dashboard.\n"
                        . "Dashboard: " . url('/') . "\n\n"
                        . "Humanity Foundation";

                    if ($dryRun) {
                        $this->line("[dry-run] approval reminder to {$user->parent->email} for {$user->employee_id}");
                        $sent++;
                    } else {
                        try {
                            $mailer->sendRaw($user->parent->email, $subject, $body, $mailerOpt, 'reminder', null);
                            $sent++;
                        } catch (\Throwable $e) {
                            $failed++;
                            Log::warning('Approval reminder mail failed for user ' . $user->id . ': ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        $this->info("Mail reminders done. sent/candidates={$sent} skipped(recent)={$skipped} failed={$failed}" . ($dryRun ? ' [dry-run]' : ''));

        return self::SUCCESS;
    }

    protected function recentlyReminded(string $email, ?string $employeeId): bool
    {
        return MailLog::where('purpose', 'reminder')
            ->where('created_at', '>=', now()->subDays(3))
            ->where('to_recipients', 'like', '%"' . $email . '"%')
            ->when($employeeId, fn ($q) => $q->where('subject', 'like', '%' . $employeeId . '%'))
            ->exists();
    }
}
