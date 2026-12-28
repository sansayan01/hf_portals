<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('purpose')->nullable()->index(); // donation_receipt, user_approved, offer_letter, etc.
            $table->string('mailable_class')->nullable();
            $table->string('mailer')->nullable(); // smtp, welcome_smtp, donation_smtp, log, ...
            $table->string('from_address')->nullable()->index();
            $table->string('from_name')->nullable();
            $table->string('from_label')->nullable(); // Donation, Welcome, Info, ...
            $table->json('to_recipients')->nullable(); // [{address, name}, ...]
            $table->string('subject')->nullable();
            $table->foreignId('related_user_id')->nullable()->constrained('users')->onDelete('set null'); // member the mail is about
            $table->foreignId('sender_user_id')->nullable()->constrained('users')->onDelete('set null'); // admin who triggered the send
            $table->string('status')->default('sent')->index(); // sent, failed
            $table->text('error_message')->nullable();
            $table->json('meta')->nullable(); // ids needed to resend (user_id, verifier_id, donation_id, ...)
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_logs');
    }
};
