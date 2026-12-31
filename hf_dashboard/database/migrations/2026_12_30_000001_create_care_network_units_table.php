<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('care_network_units', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                  // Hospital / Nursing Home name
            $table->enum('type', ['hospital', 'nursing_home', 'diagnostic', 'pharmacy'])->default('hospital');
            $table->string('district')->nullable();
            $table->string('area')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();                     // Public phone (shown if show_phone)
            $table->string('phone_alt')->nullable();
            $table->boolean('show_phone')->default(true);
            $table->string('image_path')->nullable();                // Photo/logo (storage/app/public/care_network/)
            $table->text('description')->nullable();
            $table->string('benefits')->nullable();                  // Short benefit line, e.g. "Priority admission + OT assistance"
            $table->boolean('is_featured')->default(false);          // Show in homepage highlighted section
            $table->boolean('is_active')->default(true);             // Soft on/off — website only shows active
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['is_active', 'is_featured', 'sort_order']);
            $table->index('district');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_network_units');
    }
};
