<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('care_network_doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('care_network_unit_id')
                ->constrained('care_network_units')
                ->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('specialty', 120)->nullable();
            $table->string('qualification', 200)->nullable();
            $table->string('designation', 150)->nullable();
            $table->string('opd_timings', 255)->nullable();
            $table->string('reg_no', 80)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('photo_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['care_network_unit_id', 'sort_order'], 'cn_doctors_unit_sort_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_network_doctors');
    }
};
