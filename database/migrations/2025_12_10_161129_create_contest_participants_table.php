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
       Schema::create('contest_participants', function (Blueprint $table) {
    $table->id();
    $table->foreignId('contest_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('profile_id')->nullable()->constrained()->onDelete('set null');
    $table->json('submission_data');
    $table->integer('votes_count')->default(0);
    $table->enum('status', ['pending', 'approved', 'rejected', 'winner'])->default('pending');
    $table->integer('rank')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contest_participants');
    }
};
