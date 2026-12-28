<?php

namespace App\Jobs;

use App\Models\User;
use App\Mail\DonationReceipt;
use App\Mail\NewbieInvitation;
use App\Mail\OfferLetterToUpline;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class RegistrationNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(WhatsAppService $whatsApp): void
    {
        $user = User::with(['profile', 'parent.profile'])->find($this->userId);

        if (!$user) {
            return;
        }

        try {
            try {
                $pdfUrl = route('users.joining-letter', $user->id);
            } catch (\Exception $e) {
                \Log::error('RegistrationNotificationJob Link Generation failed: ' . $e->getMessage());
            }

            // 0. Instant Donation Receipt - sent as soon as donation payment is made at registration
            //    (coupon completed OR Razorpay verified OR screenshot uploaded-for-verification).
            //    Account stays under review until admin approval.
            $isCouponPayment = str_starts_with((string) $user->payment_reference, 'COUPON-');
            $isRazorpayPayment = str_starts_with((string) $user->payment_reference, 'Razorpay');
            if ((float) $user->joining_donation > 0 && ($isCouponPayment || $isRazorpayPayment || !empty($user->payment_screenshot))) {
                try {
                    app(\App\Services\DashboardMailer::class)->sendDonationReceipt($user, null);
                } catch (\Throwable $donationEx) {
                    Log::error('RegistrationNotificationJob DonationReceipt failed for user ' . $user->id . ': ' . $donationEx->getMessage());
                }
            }

            // 1. Notify Registrar & Upline via WhatsApp
            $whatsApp->notifyNewbieRegistration($user);

            if ($user->parent) {
                $whatsApp->notifyUplineNewRegistration($user->parent, $user, $pdfUrl);

                // 2. Send Offer Letter (unsigned) to Upline ONLY via Email
                app(\App\Services\DashboardMailer::class)->sendOfferLetterToUpline($user, $user->parent);
            }
        } catch (\Throwable $e) {
            Log::error('RegistrationNotificationJob failed for user ' . $this->userId . ': ' . $e->getMessage());
        }
    }
}
