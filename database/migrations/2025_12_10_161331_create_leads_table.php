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
      Schema::create('leads', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email');
    $table->string('phone')->nullable();
    $table->string('company')->nullable();
    $table->enum('type', ['artist', 'entrepreneur', 'startup', 'freelance', 
                          'influencer', 'event', 'association', 'business']);
    $table->enum('source', ['website', 'referral', 'social', 'email', 'event', 'other']);
    $table->enum('status', ['new', 'contacted', 'qualified', 'proposal', 
                            'negotiation', 'won', 'lost'])->default('new');
    $table->text('notes')->nullable();
    $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
    $table->timestamp('contacted_at')->nullable();
    $table->timestamp('qualified_at')->nullable();
    $table->timestamp('converted_at')->nullable();
    $table->json('metadata')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
