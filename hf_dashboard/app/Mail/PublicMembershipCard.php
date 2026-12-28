<?php

namespace App\Mail;

use App\Helpers\QrCode;
use App\Mail\Concerns\HasSubjectTemplate;
use App\Models\MembershipApplication;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Log;

/**
 * Membership confirmation for public website joins: welcome/receipt email
 * with the PVC membership card (PDF, same design as the dashboard card
 * download) attached. Sent from donation@hforg.in via donation_smtp.
 */
class PublicMembershipCard extends Mailable
{
    use HasSubjectTemplate;

    public Survey $patient;

    public MembershipApplication $application;

    public RazorpayTransaction $transaction;

    public function __construct(Survey $patient, MembershipApplication $application, RazorpayTransaction $transaction)
    {
        $this->patient = $patient;
        $this->application = $application;
        $this->transaction = $transaction;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                env('DONATION_MAIL_FROM_ADDRESS', 'donation@hforg.in'),
                env('DONATION_MAIL_FROM_NAME', 'Humanity Foundation - Membership')
            ),
            subject: $this->templatedSubject('public_membership_card', 'Your HF Health Membership Card - ' . $this->patient->patient_id, [
                'name' => $this->patient->full_name ?? $this->application->full_name ?? '',
                'email' => $this->application->email ?? '',
                'employee_id' => $this->patient->patient_id ?? '',
            ])
        );
    }

    public function content(): Content
    {
        return $this->templatedContent('public_membership_card', 'emails.public_membership_card', [
            'patient' => $this->patient,
            'application' => $this->application,
            'transaction' => $this->transaction,
            'name' => $this->patient->full_name ?? $this->application->full_name ?? '',
            'email' => $this->application->email ?? '',
            'employee_id' => $this->patient->patient_id ?? '',
        ]);
    }

    public function attachments(): array
    {
        try {
            $baseUrl = rtrim((string) config('app.url'), '/');
            $verifyUrl = $baseUrl . '/verify/member/' . $this->patient->patient_id;
            $qrBase64 = QrCode::toBase64Png($verifyUrl, 3, 1);

            $pdf = Pdf::loadView('membership.cards.pvc', [
                'patient' => $this->patient,
                'qrBase64' => $qrBase64,
            ]);
            // Standard PVC dimensions: 85.6mm x 53.98mm (same as dashboard download)
            $pdf->setPaper([0, 0, 242.646, 153.018], 'landscape');

            return [
                Attachment::fromData(
                    fn () => $pdf->output(),
                    'HF_Membership_Card_' . $this->patient->patient_id . '.pdf'
                ),
            ];
        } catch (\Throwable $e) {
            Log::warning('Membership card PDF generation failed; sending email without attachment', [
                'patient_id' => $this->patient->patient_id,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}
