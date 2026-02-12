<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('analytics_settings', function (Blueprint $table) {
            $table->id();
            $table->string('measurement_id')->nullable()->comment('Google Analytics Measurement ID (G-XXXXXXXXXX)');
            $table->text('service_account_json')->nullable()->comment('Google Cloud Service Account JSON for backend widgets');
            $table->string('property_id')->nullable()->comment('Google Analytics Property ID for backend widgets');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_settings');
    }
};
