<?php

namespace App\Listeners;

use App\Models\MailLog;
use App\Models\User;
use App\Services\DashboardMailer;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Log;

/**
 * Safety net: log every mail that actually gets sent, even when it was not
 * sent through DashboardMailer (password resets, notifications, raw mails).
 * DashboardMailer::record() merges with the row created here when both fire
 * for the same mail, so entries are not duplicated.
 */
class LogSentMail
{
    public function handle(MessageSent $event): void
    {
        try {
            // Laravel 11 MessageSent: $event->message (via __get) is already the
            // Symfony Mime Email. Handle wrapped shapes defensively as well.
            $wrapped = $event->message;
            if (method_exists($wrapped, 'getSymfonySentMessage')) {
                $email = $wrapped->getSymfonySentMessage()->getMessage();
            } elseif (method_exists($wrapped, 'getMessage') && !method_exists($wrapped, 'getFrom')) {
                $email = $wrapped->getMessage();
            } else {
                $email = $wrapped;
            }

            $from = $email->getFrom()[0] ?? null;
            $fromAddress = $from?->getAddress();
            $fromName = $from?->getName();

            $recipients = [];
            foreach ($email->getTo() as $to) {
                $recipients[] = ['address' => $to->getAddress(), 'name' => $to->getName()];
            }

            $subject = $email->getSubject();
            $firstTo = $recipients[0]['address'] ?? null;
            $relatedUserId = $firstTo ? User::where('email', $firstTo)->value('id') : null;

            app(DashboardMailer::class)->record([
                'purpose' => $this->inferPurpose($subject),
                'mailable_class' => null,
                'mailer' => null,
                'from_address' => $fromAddress,
                'from_name' => $fromName,
                'from_label' => MailLog::accountLabel($fromAddress),
                'to_recipients' => $recipients,
                'subject' => $subject,
                'related_user_id' => $relatedUserId,
                'sender_user_id' => null,
                'status' => 'sent',
                'error_message' => null,
                'meta' => [],
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('LogSentMail listener failed: ' . $e->getMessage());
        }
    }

    protected function inferPurpose(?string $subject): string
    {
        $s = (string) $subject;

        return match (true) {
            str_contains($s, 'Donation Receipt (Challan)') => 'public_donation_receipt',
            str_contains($s, 'Donation Receipt') => 'donation_receipt',
            str_contains($s, 'Account Approved') => 'user_approved',
            str_contains($s, 'Pending Offer Letter') => 'offer_letter_to_upline',
            str_contains($s, 'Your Offer Letter') => 'offer_letter',
            str_contains($s, 'Membership Card') => 'public_membership_card',
            str_contains($s, 'Reset your password') || str_contains($s, 'Reset Password') => 'password_reset',
            default => 'other',
        };
    }
}
