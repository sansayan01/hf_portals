<?php

namespace App\Services;

use App\Mail\DonationReceipt;
use App\Mail\OfferLetter;
use App\Mail\OfferLetterToUpline;
use App\Mail\PublicDonationReceipt;
use App\Mail\PublicMembershipCard;
use App\Mail\UserApproved;
use App\Models\Donation;
use App\Models\MailLog;
use App\Models\MailSetting;
use App\Models\MembershipApplication;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

/**
 * Central place for sending dashboard mail.
 *
 * Every send through this service is recorded in mail_logs (success or
 * failure) with the sender mailbox, recipient, subject and the ids needed
 * to resend the exact same mail later from the Mail Log page.
 */
class DashboardMailer
{
    private ?array $routingCache = null;

    /**
     * Known Hostinger mailboxes that can be used as senders.
     * Key = mailer name in config/mail.php. An account is only actually
     * sendable when its password is set in the server .env.
     */
    public const ACCOUNT_MAILERS = [
        'donation_smtp' => ['label' => 'Donation', 'address' => 'donation@hforg.in'],
        'welcome_smtp' => ['label' => 'Welcome', 'address' => 'welcome@hforg.in'],
        'info_smtp' => ['label' => 'Info', 'address' => 'info@hforg.in'],
        'official_smtp' => ['label' => 'Official', 'address' => 'official@hforg.in'],
        'sayan_smtp' => ['label' => 'Sayan', 'address' => 'sayan@hforg.in'],
        'sk_alamgir_smtp' => ['label' => 'Sk Alamgir', 'address' => 'sk.alamgir@hforg.in'],
        'anita_kayal_smtp' => ['label' => 'Anita Kayal', 'address' => 'anita.kayal@hforg.in'],
        'chandi_ghosh_smtp' => ['label' => 'Chandi Ghosh', 'address' => 'chandi.ghosh@hforg.in'],
        'samrat_adhikary_smtp' => ['label' => 'Samrat Adhikary', 'address' => 'samrat.adhikary@hforg.in'],
        'suman_adhikary_smtp' => ['label' => 'Suman Adhikary', 'address' => 'suman.adhikary@hforg.in'],
        'umakanta_jana_smtp' => ['label' => 'Umakanta Jana', 'address' => 'umakanta.jana@hforg.in'],
    ];

    /**
     * Accounts that can actually send right now (password configured),
     * plus the '' default account. Keys are mailer names ('' = default).
     *
     * @return array<string, array{label: string, address: string, mailer: ?string}>
     */
    public static function sendableAccounts(): array
    {
        $accounts = [
            '' => [
                'label' => 'Default',
                'address' => config('mail.from.address') ?? 'donation@hforg.in',
                'mailer' => null,
            ],
        ];

        foreach (self::ACCOUNT_MAILERS as $mailer => $info) {
            $cfg = config("mail.mailers.{$mailer}");
            if (empty($cfg['password'])) {
                continue;
            }
            $accounts[$mailer] = [
                'label' => $info['label'],
                'address' => $cfg['username'] ?? $info['address'],
                'mailer' => $mailer,
            ];
        }

        return $accounts;
    }

    /**
     * Resolve which mailer a purpose should use.
     * Priority: explicit argument > routing setting (route.{purpose}) > fallback.
     * An empty routing value means the default mailer (null).
     */
    protected function resolveMailer(string $purpose, ?string $explicit, ?string $fallback): ?string
    {
        if ($explicit !== null) {
            return $explicit === '' ? null : $explicit;
        }

        try {
            if ($this->routingCache === null) {
                $this->routingCache = Schema::hasTable('mail_settings')
                    ? MailSetting::where('key', 'like', 'route.%')->pluck('value', 'key')->all()
                    : [];
            }
            $key = 'route.' . $purpose;
            if (array_key_exists($key, $this->routingCache)) {
                $value = $this->routingCache[$key];

                return $value ? $value : null;
            }
        } catch (\Throwable $e) {
            // routing table unavailable - fall through to fallback
        }

        return $fallback;
    }
    /**
     * Record one mail attempt. Never throws: logging must not break sending.
     *
     * For successful sends this merges with the row the MessageSent listener
     * may have just created for the same mail (within the last few seconds),
     * so one physical mail = one log row.
     */
    public function record(array $data): ?MailLog
    {
        try {
            if (($data['status'] ?? 'sent') === 'sent' && !empty($data['subject']) && !empty($data['to_recipients'][0]['address'] ?? null)) {
                $firstTo = $data['to_recipients'][0]['address'];

                // 1) A queued row for this mail (worker sends later) -> mark it sent.
                $existing = MailLog::where('status', 'queued')
                    ->where('subject', $data['subject'])
                    ->where('created_at', '>=', now()->subMinutes(15))
                    ->where('to_recipients', 'like', '%"address":"' . $firstTo . '"%')
                    ->oldest('id')
                    ->first();

                // 2) A row the MessageSent listener just created (sync sends) -> merge into it.
                if (!$existing) {
                    $existing = MailLog::where('status', 'sent')
                        ->where('subject', $data['subject'])
                        ->where('created_at', '>=', now()->subSeconds(15))
                        ->where('to_recipients', 'like', '%"address":"' . $firstTo . '"%')
                        ->latest('id')
                        ->first();
                }

                if ($existing) {
                    if (!empty($data['purpose']) && $data['purpose'] !== 'other') {
                        $existing->purpose = $data['purpose'];
                    }
                    $existing->mailable_class = $data['mailable_class'] ?? $existing->mailable_class;
                    $existing->mailer = $data['mailer'] ?? $existing->mailer;
                    $existing->from_name = $data['from_name'] ?? $existing->from_name;
                    $existing->from_label = $data['from_label'] ?? $existing->from_label;
                    $existing->status = 'sent';
                    $existing->error_message = null;
                    $existing->sent_at = $data['sent_at'] ?? now();
                    if (!empty($data['related_user_id'])) {
                        $existing->related_user_id = $data['related_user_id'];
                    }
                    if (!empty($data['sender_user_id'])) {
                        $existing->sender_user_id = $data['sender_user_id'];
                    }
                    $existing->meta = array_merge($existing->meta ?? [], $data['meta'] ?? []);
                    $existing->save();

                    return $existing;
                }
            }

            return MailLog::create($data);
        } catch (\Throwable $e) {
            Log::warning('MailLog record failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Send a mailable and log the attempt. Rethrows on failure (after logging)
     * so existing caller error handling keeps working.
     */
    public function sendMailable(
        string $purpose,
        Mailable $mailable,
        $to,
        ?string $mailer = null,
        ?int $relatedUserId = null,
        ?int $senderUserId = null,
        array $meta = []
    ): void {
        [$fromAddress, $fromName, $subject] = $this->envelopeInfo($mailable);
        $recipients = $this->normalizeRecipients($to);

        try {
            if ($mailer) {
                Mail::mailer($mailer)->to($to)->send($mailable);
            } else {
                Mail::to($to)->send($mailable);
            }
        } catch (\Throwable $e) {
            $this->record([
                'purpose' => $purpose,
                'mailable_class' => get_class($mailable),
                'mailer' => $mailer ?? config('mail.default'),
                'from_address' => $fromAddress,
                'from_name' => $fromName,
                'from_label' => MailLog::accountLabel($fromAddress),
                'to_recipients' => $recipients,
                'subject' => $subject,
                'related_user_id' => $relatedUserId,
                'sender_user_id' => $senderUserId,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'meta' => $meta,
                'sent_at' => null,
            ]);

            throw $e;
        }

        // With a database queue the mail is only queued here; the worker
        // sends it later and the MessageSent listener flips the row to sent.
        $isQueued = $mailable instanceof ShouldQueue && config('queue.default') !== 'sync';

        $this->record([
            'purpose' => $purpose,
            'mailable_class' => get_class($mailable),
            'mailer' => $mailer ?? config('mail.default'),
            'from_address' => $fromAddress,
            'from_name' => $fromName,
            'from_label' => MailLog::accountLabel($fromAddress),
            'to_recipients' => $recipients,
            'subject' => $subject,
            'related_user_id' => $relatedUserId,
            'sender_user_id' => $senderUserId,
            'status' => $isQueued ? 'queued' : 'sent',
            'error_message' => null,
            'meta' => array_merge($meta, $isQueued ? ['queued' => true] : []),
            'sent_at' => $isQueued ? null : now(),
        ]);
    }

    public function sendDonationReceipt(User $user, ?User $verifier = null, ?string $mailer = null): void
    {
        $this->sendMailable(
            'donation_receipt',
            new DonationReceipt($user, $verifier),
            $user->email,
            $this->resolveMailer('donation_receipt', $mailer, null),
            $user->id,
            $verifier?->id,
            ['user_id' => $user->id, 'verifier_id' => $verifier?->id]
        );
    }

    public function sendUserApproved(User $user, User $approver, ?string $mailer = null): void
    {
        $this->sendMailable(
            'user_approved',
            new UserApproved($user, $approver),
            $user->email,
            $this->resolveMailer('user_approved', $mailer, null),
            $user->id,
            $approver->id,
            ['user_id' => $user->id, 'approver_id' => $approver->id]
        );
    }

    public function sendOfferLetter(User $user, ?string $mailer = null): void
    {
        $this->sendMailable(
            'offer_letter',
            new OfferLetter($user),
            $user->email,
            $this->resolveMailer('offer_letter', $mailer, 'welcome_smtp'),
            $user->id,
            null,
            ['user_id' => $user->id]
        );
    }

    public function sendOfferLetterToUpline(User $newbie, User $upline, ?string $mailer = null): void
    {
        $this->sendMailable(
            'offer_letter_to_upline',
            new OfferLetterToUpline($newbie, $upline),
            $upline->email,
            $this->resolveMailer('offer_letter_to_upline', $mailer, null),
            $newbie->id,
            null,
            ['newbie_id' => $newbie->id, 'upline_id' => $upline->id, 'user_id' => $newbie->id]
        );
    }

    public function sendPublicDonationReceipt(Donation $donation, string $recipient, ?string $mailer = null): void
    {
        $this->sendMailable(
            'public_donation_receipt',
            new PublicDonationReceipt($donation),
            $recipient,
            $this->resolveMailer('public_donation_receipt', $mailer, 'donation_smtp'),
            null,
            null,
            ['donation_id' => $donation->id]
        );
    }

    public function sendPublicMembershipCard(Survey $patient, MembershipApplication $application, RazorpayTransaction $transaction, string $recipient, ?string $mailer = null): void
    {
        $this->sendMailable(
            'public_membership_card',
            new PublicMembershipCard($patient, $application, $transaction),
            $recipient,
            $this->resolveMailer('public_membership_card', $mailer, 'donation_smtp'),
            null,
            null,
            ['patient_id' => $patient->id, 'application_id' => $application->id, 'transaction_id' => $transaction->id]
        );
    }

    /**
     * Plain-text mail (used by tests and the compose feature).
     */
    public function sendRaw(string $to, string $subject, string $body, ?string $mailer = null, string $purpose = 'other', ?int $senderUserId = null): void
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        if ($mailer) {
            $mailCfg = config("mail.mailers.{$mailer}") ?? [];
            $fromAddress = $mailCfg['username'] ?? $fromAddress;
        }

        try {
            if ($mailer) {
                Mail::mailer($mailer)->raw($body, function ($message) use ($to, $subject, $fromAddress, $fromName) {
                    $message->from($fromAddress, $fromName)->to($to)->subject($subject);
                });
            } else {
                Mail::raw($body, function ($message) use ($to, $subject) {
                    $message->to($to)->subject($subject);
                });
            }
        } catch (\Throwable $e) {
            $this->record([
                'purpose' => $purpose,
                'mailable_class' => null,
                'mailer' => $mailer ?? config('mail.default'),
                'from_address' => $fromAddress,
                'from_name' => $fromName,
                'from_label' => MailLog::accountLabel($fromAddress),
                'to_recipients' => [['address' => $to, 'name' => null]],
                'subject' => $subject,
                'related_user_id' => null,
                'sender_user_id' => $senderUserId,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'meta' => [],
                'sent_at' => null,
            ]);

            throw $e;
        }

        $this->record([
            'purpose' => $purpose,
            'mailable_class' => null,
            'mailer' => $mailer ?? config('mail.default'),
            'from_address' => $fromAddress,
            'from_name' => $fromName,
            'from_label' => MailLog::accountLabel($fromAddress),
            'to_recipients' => [['address' => $to, 'name' => null]],
            'subject' => $subject,
            'related_user_id' => null,
            'sender_user_id' => $senderUserId,
            'status' => 'sent',
            'error_message' => null,
            'meta' => [],
            'sent_at' => now(),
        ]);
    }

    /**
     * Resend a logged mail. The new attempt is itself logged as a new row.
     */
    public function resend(MailLog $log, ?User $actor = null): void
    {
        $meta = $log->meta ?? [];
        $firstTo = $log->to_recipients[0]['address'] ?? null;

        switch ($log->purpose) {
            case 'donation_receipt':
                $user = User::find($meta['user_id'] ?? $log->related_user_id);
                $verifier = !empty($meta['verifier_id']) ? User::find($meta['verifier_id']) : null;
                if (!$user) {
                    throw new \RuntimeException('User for this mail no longer exists.');
                }
                $this->sendDonationReceipt($user, $verifier);
                break;

            case 'user_approved':
                $user = User::find($meta['user_id'] ?? $log->related_user_id);
                $approver = (!empty($meta['approver_id']) ? User::find($meta['approver_id']) : null) ?? $actor;
                if (!$user || !$approver) {
                    throw new \RuntimeException('User or approver for this mail no longer exists.');
                }
                $this->sendUserApproved($user, $approver);
                break;

            case 'offer_letter':
                $user = User::find($meta['user_id'] ?? $log->related_user_id);
                if (!$user) {
                    throw new \RuntimeException('User for this mail no longer exists.');
                }
                $this->sendOfferLetter($user);
                break;

            case 'offer_letter_to_upline':
                $newbie = User::find($meta['newbie_id'] ?? $meta['user_id'] ?? $log->related_user_id);
                $upline = (!empty($meta['upline_id']) ? User::find($meta['upline_id']) : null)
                    ?? ($firstTo ? User::where('email', $firstTo)->first() : null);
                if (!$newbie || !$upline) {
                    throw new \RuntimeException('New member or upline for this mail no longer exists.');
                }
                $this->sendOfferLetterToUpline($newbie, $upline);
                break;

            case 'public_donation_receipt':
                $donation = !empty($meta['donation_id']) ? Donation::find($meta['donation_id']) : null;
                if (!$donation || !$firstTo) {
                    throw new \RuntimeException('Donation for this mail no longer exists.');
                }
                $this->sendPublicDonationReceipt($donation, $firstTo);
                break;

            case 'public_membership_card':
                $patient = !empty($meta['patient_id']) ? Survey::find($meta['patient_id']) : null;
                $application = !empty($meta['application_id']) ? MembershipApplication::find($meta['application_id']) : null;
                $transaction = !empty($meta['transaction_id']) ? RazorpayTransaction::find($meta['transaction_id']) : null;
                if (!$patient || !$application || !$transaction || !$firstTo) {
                    throw new \RuntimeException('Membership data for this mail no longer exists.');
                }
                $this->sendPublicMembershipCard($patient, $application, $transaction, $firstTo);
                break;

            default:
                throw new \InvalidArgumentException('Resend is not supported for this mail type yet.');
        }
    }

    /**
     * Extract from/subject from a mailable envelope, with config fallback.
     *
     * @return array{0: ?string, 1: ?string, 2: ?string}
     */
    protected function envelopeInfo(Mailable $mailable): array
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        $subject = null;

        try {
            $envelope = $mailable->envelope();
            $subject = $envelope->subject;
            // Envelope "from" can be a single Address or an array of them.
            $fromProp = $envelope->from;
            $from = is_array($fromProp) ? ($fromProp[0] ?? null) : $fromProp;
            if ($from instanceof Address) {
                $fromAddress = $from->address;
                $fromName = $from->name;
            }
        } catch (\Throwable $e) {
            // fall back to global from config
        }

        return [$fromAddress, $fromName, $subject];
    }

    protected function normalizeRecipients($to): array
    {
        if (is_string($to)) {
            return [['address' => $to, 'name' => null]];
        }
        if ($to instanceof Address) {
            return [['address' => $to->address, 'name' => $to->name]];
        }
        if (is_array($to)) {
            $out = [];
            foreach ($to as $item) {
                if ($item instanceof Address) {
                    $out[] = ['address' => $item->address, 'name' => $item->name];
                } elseif (is_string($item)) {
                    $out[] = ['address' => $item, 'name' => null];
                }
            }

            return $out;
        }

        return [];
    }
}
