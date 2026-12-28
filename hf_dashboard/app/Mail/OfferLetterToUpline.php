<?php

namespace App\Mail;

use App\Mail\Concerns\HasSubjectTemplate;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfferLetterToUpline extends Mailable
{
    use Queueable, SerializesModels, HasSubjectTemplate;

    public $newbie;
    public $upline;

    /**
     * Create a new message instance.
     */
    public function __construct(User $newbie, User $upline)
    {
        $this->newbie = $newbie;
        $this->upline = $upline;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->templatedSubject('offer_letter_to_upline', 'Pending Offer Letter for Team Member: ' . ($this->newbie->profile->full_name ?? 'New Member'), [
                'name' => $this->newbie->profile->full_name ?? '',
                'email' => $this->upline->email ?? '',
                'employee_id' => $this->newbie->employee_id ?? '',
            ]),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return $this->templatedContent('offer_letter_to_upline', 'emails.offer_letter_to_upline', [
            'newbie' => $this->newbie,
            'upline' => $this->upline,
            'name' => $this->newbie->profile->full_name ?? '',
            'email' => $this->upline->email ?? '',
            'employee_id' => $this->newbie->employee_id ?? '',
        ]);
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
