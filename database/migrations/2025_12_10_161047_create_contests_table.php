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
     Schema::create('contests', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('description');
    $table->enum('type', ['talent', 'engagement', 'conversion', 'community', 
                          'sourcing', 'event', 'social', 'premium']);
    $table->string('objective');
    $table->json('rules');
    $table->json('prizes');
    $table->enum('status', ['draft', 'active', 'ended', 'cancelled'])->default('draft');
    $table->dateTime('started_at');
    $table->dateTime('ended_at')->nullable();
    $table->dateTime('winner_announced_at')->nullable();
    $table->integer('participation_count')->default(0);
    $table->boolean('voting_enabled')->default(true);
    $table->boolean('featured')->default(false);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};
