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
       Schema::create('packages', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->enum('type', ['flash', 'hebdo', 'decouverte', 'basique', 
                          'standard', 'premium', 'elite', 'event', 
                          'association', 'influencer', 'carte']);
    $table->decimal('price', 10, 2);
    $table->text('description');
    $table->json('features');
    $table->integer('duration_days')->default(30);
    $table->integer('posts_count')->default(0);
    $table->integer('stories_count')->default(0);
    $table->boolean('video_included')->default(false);
    $table->boolean('photo_session_included')->default(false);
    $table->decimal('ad_budget_suggested', 10, 2)->nullable();
    $table->integer('priority')->default(0);
    $table->boolean('active')->default(true);
    $table->json('special_offer')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
