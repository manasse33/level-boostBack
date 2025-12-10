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
      Schema::create('deliverables', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['visual', 'video', 'photo', 'report', 'other']);
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('file_path')->nullable();
    $table->string('file_url')->nullable();
    $table->enum('status', ['pending', 'in_progress', 'delivered', 'approved', 'rejected'])->default('pending');
    $table->timestamp('delivered_at')->nullable();
    $table->timestamp('approved_at')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliverables');
    }
};
