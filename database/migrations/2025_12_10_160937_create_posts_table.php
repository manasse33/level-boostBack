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
    $table->id();
    $table->foreignId('profile_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['image', 'video', 'carousel', 'story', 'article']);
    $table->string('title');
    $table->text('content')->nullable();
    $table->json('media')->nullable();
    $table->enum('status', ['draft', 'scheduled', 'published', 'archived'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->timestamp('scheduled_at')->nullable();
    $table->json('platform')->nullable();
    $table->json('engagement_data')->nullable();
    $table->integer('views_count')->default(0);
    $table->integer('likes_count')->default(0);
    $table->integer('shares_count')->default(0);
    $table->timestamps();
    $table->softDeletes();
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
