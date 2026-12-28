<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MailLog extends Model
{
    protected $fillable = [
        'purpose',
        'mailable_class',
        'mailer',
        'from_address',
        'from_name',
        'from_label',
        'to_recipients',
        'subject',
        'related_user_id',
        'sender_user_id',
        'status',
        'error_message',
        'meta',
        'sent_at',
    ];

    protected $casts = [
        'to_recipients' => 'array',
        'meta' => 'array',
        'sent_at' => 'datetime',
    ];

    public const PURPOSE_LABELS = [
        'donation_receipt' => 'Donation Receipt',
        'user_approved' => 'Account Approved',
        'offer_letter' => 'Offer Letter',
        'offer_letter_to_upline' => 'Offer Letter (to Upline)',
        'public_donation_receipt' => 'Donation Challan (Public)',
        'public_membership_card' => 'Membership Card (Public)',
        'password_reset' => 'Password Reset',
        'reminder' => 'Reminder',
        'compose' => 'Composed Mail',
        'other' => 'Other',
    ];

    /**
     * Existing system mail templates (mailable class + default blade view).
     * Body overrides for these purposes are stored in mail_body_overrides,
     * subject overrides in mail_settings as subject.{purpose}.
     */
    public const SYSTEM_TEMPLATES = [
        'donation_receipt' => [
            'label' => 'Donation Receipt',
            'view' => 'emails.donation_receipt',
            'variables' => ['$user', '$verifier', '$name', '$email', '$employee_id', '$amount'],
        ],
        'user_approved' => [
            'label' => 'Account Approved (Welcome)',
            'view' => 'emails.user_approved',
            'variables' => ['$user', '$approver', '$name', '$email', '$employee_id'],
        ],
        'offer_letter' => [
            'label' => 'Offer Letter',
            'view' => 'emails.offer_letter',
            'note' => 'Offer letter PDF hamesha attach hoga',
            'variables' => ['$user', '$name', '$email', '$employee_id'],
        ],
        'offer_letter_to_upline' => [
            'label' => 'Offer Letter (to Upline)',
            'view' => 'emails.offer_letter_to_upline',
            'variables' => ['$newbie', '$upline', '$name', '$email', '$employee_id'],
        ],
        'public_donation_receipt' => [
            'label' => 'Donation Challan (Public Website)',
            'view' => 'emails.public_donation_receipt',
            'variables' => ['$donation', '$name', '$email', '$amount', '$receipt'],
        ],
        'public_membership_card' => [
            'label' => 'Membership Card (Public Website)',
            'view' => 'emails.public_membership_card',
            'note' => 'Membership card PDF hamesha attach hoga',
            'variables' => ['$patient', '$application', '$transaction', '$name', '$email', '$employee_id'],
        ],
    ];

    /**
     * Purposes whose sender mailer can be configured from the Mail Logs page.
     */
    public const ROUTABLE_PURPOSES = [
        'donation_receipt',
        'user_approved',
        'offer_letter',
        'offer_letter_to_upline',
        'public_donation_receipt',
        'public_membership_card',
    ];

    public static function purposeLabel(?string $purpose): string
    {
        return self::PURPOSE_LABELS[$purpose ?? ''] ?? ($purpose ?: 'Other');
    }

    /**
     * Human label for a sender mailbox address.
     */
    public static function accountLabel(?string $address): string
    {
        return match (strtolower((string) $address)) {
            'donation@hforg.in' => 'Donation',
            'welcome@hforg.in' => 'Welcome',
            'info@hforg.in' => 'Info',
            '' => 'Default',
            default => $address,
        };
    }

    public function relatedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    public function senderUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }
}
