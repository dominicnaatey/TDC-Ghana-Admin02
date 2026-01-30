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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('status')->default('planning')->after('description');
            $table->string('project_type')->nullable()->after('status');
            $table->string('category')->nullable()->after('project_type');
            $table->boolean('is_featured')->default(false)->after('category');
            
            $table->string('location')->nullable()->after('is_featured');
            $table->string('landmark')->nullable()->after('location');
            
            $table->decimal('budget', 15, 2)->nullable()->after('landmark');
            $table->integer('beneficiaries')->nullable()->after('budget');
            
            $table->json('image_gallery')->nullable()->after('cover_image_path');
            
            $table->json('facilities')->nullable()->after('beneficiaries');
            $table->json('features')->nullable()->after('facilities');
            $table->json('key_features')->nullable()->after('features');
            $table->text('highlights')->nullable()->after('key_features');
            
            $table->json('apartment_types')->nullable()->after('highlights');
            $table->json('payment_details')->nullable()->after('apartment_types');
            $table->json('contact_info')->nullable()->after('payment_details');
            $table->json('phasing')->nullable()->after('contact_info');
            $table->json('announcements')->nullable()->after('phasing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'project_type',
                'category',
                'is_featured',
                'location',
                'landmark',
                'budget',
                'beneficiaries',
                'image_gallery',
                'facilities',
                'features',
                'key_features',
                'highlights',
                'apartment_types',
                'payment_details',
                'contact_info',
                'phasing',
                'announcements',
            ]);
        });
    }
};
