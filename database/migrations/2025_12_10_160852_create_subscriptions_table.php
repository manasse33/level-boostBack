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
       Schema::create('subscriptions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('profile_id')->nullable()->constrained()->onDelete('set null');
    $table->foreignId('package_id')->constrained()->onDelete('cascade');
    $table->enum('status', ['active', 'cancelled', 'expired', 'suspended'])->default('active');
    $table->decimal('price', 10, 2);
    $table->enum('billing_cycle', ['monthly', 'quarterly', 'yearly'])->default('monthly');
    $table->dateTime('started_at');
    $table->dateTime('expires_at')->nullable();
    $table->timestamp('cancelled_at')->nullable();
    $table->boolean('auto_renew')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
