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
        Schema::create('referral_programs', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // e.g., "Program Launching Awal"
        $table->boolean('is_active')->default(true);

        // "Give 50K..." (untuk si Pendaftar Baru)
        $table->decimal('reward_referee', 15, 2)->default(0); // Saldo untuk user baru

        // "...Get 50K" (untuk si Pengajak)
        $table->decimal('reward_referrer', 15, 2)->default(0); // Saldo untuk user lama

        // Kapan si Pengajak dapat duitnya?
        $table->enum('trigger_on', ['signup', 'first_payment'])->default('first_payment');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_programs');
    }
};
