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
        Schema::rename('gallery_images', 'galleries');

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('slug')->unique()->after('title');
            $table->text('description')->nullable()->after('slug');
            $table->json('images')->nullable()->after('description');
            $table->dropColumn(['image_path', 'caption']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('image_path')->nullable(); // Made nullable to avoid rollback issues
            $table->text('caption')->nullable();
            $table->dropColumn(['slug', 'description', 'images']);
        });

        Schema::rename('galleries', 'gallery_images');
    }
};
