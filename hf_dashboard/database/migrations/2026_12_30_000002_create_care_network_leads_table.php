<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('care_network_leads', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->string('contact_person')->nullable();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->enum('type', ['hospital', 'nursing_home', 'diagnostic', 'pharmacy'])->default('hospital');
            $table->string('district')->nullable();
            $table->string('area')->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['new', 'contacted', 'converted', 'rejected'])->default('new');
            $table->foreignId('converted_unit_id')->nullable()->constrained('care_network_units')->onDelete('set null');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_network_leads');
    }
};
