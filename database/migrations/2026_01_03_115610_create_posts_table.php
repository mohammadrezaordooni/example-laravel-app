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
        Schema::create('posts', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Basic Post Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable(); // Short summary for listing
            $table->longText('content'); // Full post content
            $table->text('meta_description')->nullable(); // For SEO
            $table->json('meta_keywords')->nullable(); // For SEO

            // Media
            $table->string('featured_image')->nullable(); // Main image URL
            $table->json('gallery_images')->nullable(); // Array of additional images
            $table->string('video_url')->nullable(); // Embedded video

            // Post Status & Visibility
            $table->enum('status', ['draft', 'published', 'archived', 'pending_review'])->default('draft');
            $table->enum('visibility', ['public', 'private', 'password_protected'])->default('public');

            // Relationships
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Author
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            // Statistics
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);

            // Timestamps & Soft Deletes
            $table->timestamps();
            $table->softDeletes(); // deleted_at column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
