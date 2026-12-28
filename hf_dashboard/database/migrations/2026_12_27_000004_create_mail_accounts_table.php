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
        Schema::create('mail_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('address')->unique();
            $table->string('resource_id')->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('storage_used')->default(0);
            $table->unsignedBigInteger('storage_quota')->default(0);
            $table->unsignedInteger('messages_used')->default(0);
            $table->unsignedInteger('messages_quota')->default(0);
            $table->unsignedInteger('aliases_count')->default(0);
            $table->boolean('is_catchall')->default(false);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_accounts');
    }
};
