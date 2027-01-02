<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('care_network_units', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('image_path');
            $table->json('specialties')->nullable()->after('description');
            $table->json('facilities')->nullable()->after('specialties');
            $table->string('timings')->nullable()->after('facilities');
            $table->boolean('is_emergency_24x7')->default(false)->after('timings');
            $table->string('concession')->nullable()->after('benefits');
            $table->string('website')->nullable()->after('concession');
            $table->string('maps_url')->nullable()->after('website');
            $table->decimal('latitude', 10, 7)->nullable()->after('maps_url');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->date('empanelled_since')->nullable()->after('longitude');
            $table->string('whatsapp', 30)->nullable()->after('phone_alt');
        });
    }

    public function down(): void
    {
        Schema::table('care_network_units', function (Blueprint $table) {
            $table->dropColumn([
                'logo_path', 'specialties', 'facilities', 'timings', 'is_emergency_24x7',
                'concession', 'website', 'maps_url', 'latitude', 'longitude',
                'empanelled_since', 'whatsapp',
            ]);
        });
    }
};
