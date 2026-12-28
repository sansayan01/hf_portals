<?php

namespace App\Services;

use App\Mail\PublicDonationReceipt;
use App\Mail\PublicMembershipCard;
use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\MedicineDistribution;
use App\Models\MembershipApplication;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Applies the business effect of a paid Razorpay transaction when the record
 * already exists (membership upgrade, medicine due clearance, public donation).
 *
 * Called from the Razorpay webhook as a safety net for cases where the browser
 * was closed after payment but before the form was submitted. Every branch is
 * idempotent: if the normal form submit already applied the effect, this is a
 * no-op (and vice versa).
 *
 * Purposes whose records are created BY the payment form itself
 * (joining, medicine, pathology) are no-ops here — the form submit links the
 * transaction, and the webhook simply guarantees the transaction row is paid.
 */
class PaymentFinalizerService
{
    public function finalizePaidTransaction(RazorpayTransaction $transaction): void
    {
        if ($transaction->status !== 'paid') {
            return;
        }

        match ($transaction->purpose) {
            'membership' => $this->finalizeMembership($transaction),
            'membership_public' => $this->finalizePublicMembership($transaction),
            'medicine_due' => $this->finalizeMedicineDue($transaction),
            'donation' => $this->finalizeDonation($transaction),
            default => null,
        };
    }

    private function finalizeMembership(RazorpayTransaction $transaction): void
    {
        $patient = Survey::find($transaction->subject_id);
        if (!$patient || $patient->is_member) {
            return;
        }

        $amount = (float) $transaction->amount;

        $patient->membership_fee = $amount;
        $patient->discount_percentage = 0;
        $patient->discount_amount = 0;
        $patient->final_amount = $amount;
        $patient->amount_paid = $amount;
        $patient->due_amount = 0;
        $patient->payment_method = 'Razorpay (Ref: ' . $transaction->payment_id . ')';
        $patient->razorpay_order_id = $transaction->order_id;
        $patient->razorpay_payment_id = $transaction->payment_id;
        $patient->is_member = true;
        $patient->patient_id = Survey::generateMembershipId();
        $patient->save();

        app(IncentiveService::class)->applyIncentive($patient->creator, 'membership', $amount);

        ActivityLog::logActivity(
            action: 'member_registered',
            description: "Patient upgraded to Member via Razorpay: {$patient->full_name} ({$patient->patient_id})",
            modelType: 'App\Models\Survey',
            modelId: $patient->id
        );
    }

    /**
     * Public website join (hforg.in/membership/apply): convert a paid
     * application into a premium member owned by the website system user,
     * then email the member their card + receipt. Idempotent — the survey_id
     * link on the application is the guard, so the form verify and the
     * webhook can both call this safely. No incentive is applied for
     * self-joins (there is no referring RO).
     */
    private function finalizePublicMembership(RazorpayTransaction $transaction): void
    {
        $member = null;
        $applicationForMail = null;

        DB::transaction(function () use ($transaction, &$member, &$applicationForMail) {
            $application = MembershipApplication::whereKey($transaction->subject_id)
                ->lockForUpdate()
                ->first();

            if (!$application || $application->survey_id) {
                return;
            }

            // Race guard: the same phone became a member through another path
            // between order creation and payment (e.g. office registration).
            if (Survey::where('phone_number', $application->phone_number)->exists()) {
                Log::warning('Public membership payment received but phone already a member; flagged for office follow-up', [
                    'application_id' => $application->id,
                    'phone' => $application->phone_number,
                    'payment_id' => $transaction->payment_id,
                ]);
                $application->update([
                    'status' => 'failed',
                    'razorpay_payment_id' => $transaction->payment_id,
                    'payment_method' => $transaction->payment_method,
                    'paid_at' => $transaction->paid_at ?: now(),
                ]);
                return;
            }

            $amount = (float) $transaction->amount > 0
                ? (float) $transaction->amount
                : RazorpayService::MEMBERSHIP_FEE;

            $websiteUser = MembershipApplication::websiteUser();

            $member = Survey::create([
                'full_name' => $application->full_name,
                'relative_name' => $application->relative_name,
                'age' => $application->age,
                'gender' => $application->gender,
                'phone_number' => $application->phone_number,
                'address' => $application->address,
                'pin' => $application->pin,
                'aadhar_number' => $application->aadhar_number,
                'pan_number' => $application->pan_number,
                'blood_group' => $application->blood_group,
                'district' => $application->district,
                'block' => $application->block,
                'gp' => $application->gp,
                'landmark' => $application->landmark,
                'past_diseases' => $application->past_diseases,
                'health_issues' => $application->health_issues,
                'insurance_loan_req' => $application->insurance_loan_req ?: 'No',
                'is_member' => true,
                'patient_id' => Survey::generateMembershipId(),
                'membership_fee' => $amount,
                'discount_percentage' => 0,
                'discount_amount' => 0,
                'final_amount' => $amount,
                'amount_paid' => $amount,
                'due_amount' => 0,
                'payment_method' => 'Website Online - Razorpay (Ref: ' . $transaction->payment_id . ')',
                'razorpay_order_id' => $transaction->order_id,
                'razorpay_payment_id' => $transaction->payment_id,
                'created_by' => $websiteUser->id,
            ]);

            $application->update([
                'status' => 'paid',
                'survey_id' => $member->id,
                'razorpay_order_id' => $transaction->order_id,
                'razorpay_payment_id' => $transaction->payment_id,
                'payment_method' => $transaction->payment_method,
                'paid_at' => $transaction->paid_at ?: now(),
            ]);
            $applicationForMail = $application->fresh();

            ActivityLog::logActivity(
                action: 'member_registered',
                description: "Member registered via website: {$member->full_name} ({$member->patient_id})",
                modelType: 'App\Models\Survey',
                modelId: $member->id
            );
        });

        if ($member && $applicationForMail) {
            $this->sendMembershipCardMail($member, $applicationForMail, $transaction);
        }
    }

    /**
     * Email the membership card (PDF attachment) + receipt to the new member
     * from donation@hforg.in. Runs once, on the application -> member
     * transition. Failures are logged, never break the payment flow — the
     * office can always re-download the card from the dashboard.
     */
    private function sendMembershipCardMail(Survey $member, MembershipApplication $application, RazorpayTransaction $transaction): void
    {
        $recipient = $application->email ?: $transaction->payer_email;
        if (!$recipient) {
            Log::warning('Membership card mail skipped: no member email available', ['application_id' => $application->id]);
            return;
        }

        try {
            app(DashboardMailer::class)->sendPublicMembershipCard($member, $application, $transaction, $recipient);
        } catch (\Throwable $e) {
            Log::warning('Membership card mail failed', [
                'application_id' => $application->id,
                'membership_id' => $member->patient_id,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function finalizeMedicineDue(RazorpayTransaction $transaction): void
    {
        $distribution = MedicineDistribution::find($transaction->subject_id);
        if (!$distribution || (float) $distribution->due_amount <= 0) {
            return;
        }

        // Already credited by the clear-due form submit.
        if ($distribution->razorpay_payment_id && $distribution->razorpay_payment_id === $transaction->payment_id) {
            return;
        }

        $amount = min((float) $transaction->amount, (float) $distribution->due_amount);

        $distribution->amount_paid = (float) $distribution->amount_paid + $amount;
        $distribution->due_amount = max(0, (float) $distribution->due_amount - $amount);
        $distribution->razorpay_order_id = $transaction->order_id;
        $distribution->razorpay_payment_id = $transaction->payment_id;
        $distribution->save();
    }

    private function finalizeDonation(RazorpayTransaction $transaction): void
    {
        $donation = Donation::find($transaction->subject_id);
        if (!$donation || $donation->isPaid()) {
            return;
        }

        $donation->update([
            'status' => 'paid',
            'razorpay_order_id' => $transaction->order_id,
            'razorpay_payment_id' => $transaction->payment_id,
            'payment_method' => $transaction->payment_method,
            'receipt_number' => $donation->receipt_number ?: Donation::generateReceiptNumber(),
            'paid_at' => $transaction->paid_at ?: now(),
        ]);

        $this->sendDonationChallan($donation->fresh(), $transaction);
    }

    /**
     * Email the donation challan (receipt) to the donor from donation@hforg.in.
     * Runs exactly once — only on the pending -> paid transition above.
     * Failures are logged, never allowed to break the payment flow.
     */
    private function sendDonationChallan(Donation $donation, RazorpayTransaction $transaction): void
    {
        $recipient = $donation->email ?: $transaction->payer_email;
        if (!$recipient) {
            Log::warning('Donation challan skipped: no donor email available', ['donation_id' => $donation->id]);
            return;
        }

        try {
            app(DashboardMailer::class)->sendPublicDonationReceipt($donation, $recipient);
        } catch (\Throwable $e) {
            Log::warning('Donation challan mail failed', [
                'donation_id' => $donation->id,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
