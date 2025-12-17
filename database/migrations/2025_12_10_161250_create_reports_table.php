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
      Schema::create('reports', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('profile_id')->constrained()->onDelete('cascade');
    $table->dateTime('period_start');
    $table->dateTime('period_end')->nullable();
    $table->json('metrics');
    $table->json('recommendations')->nullable();
    $table->enum('type', ['weekly', 'monthly', 'campaign', 'final']);
    $table->dateTime('generated_at');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
