<?php

namespace App\Services;

use App\Mail\DonationReceipt;
use App\Mail\OfferLetter;
use App\Mail\OfferLetterToUpline;
use App\Mail\PublicDonationReceipt;
use App\Mail\PublicMembershipCard;
use App\Mail\UserApproved;
use App\Models\Donation;
use App\Models\MembershipApplication;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Mail\Mailable;

/**
 * Builds sample (dummy) mailables so system mail templates can be
 * previewed in the dashboard without sending any real mail.
 */
class MailTemplatePreviewService
{
    public function build(string $purpose): Mailable
    {
        $user = $this->dummyUser('Test Member', 'test.member@example.com', 'TEST001', 999);
        $approver = $this->dummyUser('Test Approver', 'test.approver@example.com', 'TEST002', 0);

        return match ($purpose) {
            'donation_receipt' => new DonationReceipt($user, $approver),
            'user_approved' => new UserApproved($user, $approver),
            'offer_letter' => new OfferLetter($user),
            'offer_letter_to_upline' => new OfferLetterToUpline($user, $approver),
            'public_donation_receipt' => new PublicDonationReceipt($this->dummyDonation()),
            'public_membership_card' => $this->buildMembershipCard(),
            default => throw new \InvalidArgumentException('Unknown mail template purpose: ' . $purpose),
        };
    }

    public function render(string $purpose): string
    {
        return $this->build($purpose)->render();
    }

    protected function buildMembershipCard(): PublicMembershipCard
    {
        $patient = new Survey;
        $patient->forceFill([
            'patient_id' => 'TEST001',
            'full_name' => 'Test Member',
            'email' => 'test.member@example.com',
            'phone_number' => '9999999999',
        ]);

        $application = new MembershipApplication;
        $application->forceFill([
            'full_name' => 'Test Member',
            'email' => 'test.member@example.com',
            'phone_number' => '9999999999',
            'amount' => 200,
            'paid_at' => now(),
        ]);

        $transaction = new RazorpayTransaction;
        $transaction->forceFill([
            'amount' => 200,
            'payment_method' => 'upi',
            'payment_id' => 'pay_test123',
            'razorpay_payment_id' => 'pay_test123',
            'paid_at' => now(),
            'created_at' => now(),
        ]);

        return new PublicMembershipCard($patient, $application, $transaction);
    }

    protected function dummyDonation(): Donation
    {
        $donation = new Donation;
        $donation->forceFill([
            'name' => 'Test Donor',
            'email' => 'test.donor@example.com',
            'phone' => '9999999999',
            'address' => 'Kolkata, West Bengal',
            'amount' => 501,
            'receipt_number' => 'HF/TEST/001',
            'razorpay_payment_id' => 'pay_test123',
            'payment_method' => 'upi',
            'paid_at' => now(),
            'created_at' => now(),
        ]);

        return $donation;
    }

    protected function dummyUser(string $name, string $email, string $employeeId, float $donation): User
    {
        $user = new User;
        $user->forceFill([
            'id' => 999999,
            'email' => $email,
            'employee_id' => $employeeId,
            'designation' => 'bm',
            'joining_donation' => $donation,
            'payment_status' => 'completed',
            'payment_reference' => 'COUPON-TEST',
        ]);

        $profile = new UserProfile;
        $profile->forceFill([
            'full_name' => $name,
            'phone_number' => '9999999999',
            'email' => $email,
            'address' => 'Kolkata, West Bengal',
        ]);

        $user->setRelation('profile', $profile);

        return $user;
    }
}
