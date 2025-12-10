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
        Schema::create('campaigns', function (Blueprint $table) {
    $table->id();
    $table->foreignId('profile_id')->constrained()->onDelete('cascade');
    $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
    $table->string('name');
    $table->enum('type', ['awareness', 'engagement', 'conversion', 'traffic']);
    $table->decimal('budget', 10, 2);
    $table->decimal('spent', 10, 2)->default(0);
    $table->json('platform');
    $table->json('targeting')->nullable();
    $table->enum('status', ['draft', 'active', 'paused', 'completed'])->default('draft');
    $table->timestamp('started_at')->nullable();
    $table->timestamp('ended_at')->nullable();
    $table->json('metrics')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
