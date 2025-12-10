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
        Schema::create('profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['artist', 'entrepreneur', 'startup', 'freelance', 
                          'influencer', 'event', 'association', 'business']);
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description');
    $table->string('category')->nullable();
    $table->string('logo')->nullable();
    $table->string('cover_image')->nullable();
    $table->string('website')->nullable();
    $table->json('social_links')->nullable();
    $table->boolean('featured')->default(false);
    $table->enum('status', ['draft', 'active', 'paused', 'archived'])->default('draft');
    $table->integer('views_count')->default(0);
    $table->decimal('rating', 3, 2)->nullable();
    $table->json('meta_data')->nullable();
    $table->timestamps();
    $table->softDeletes();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
