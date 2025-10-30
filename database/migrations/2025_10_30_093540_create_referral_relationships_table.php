<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('referral_relationships', function (Blueprint $table) {
            $table->id();

            // Siapa yang mengajak? (Rina)
            $table->foreignId('referrer_user_id')->constrained('users')->onDelete('cascade');

            // Siapa yang diajak? (Budi)
            $table->foreignId('referee_user_id')->constrained('users')->onDelete('cascade');

            $table->foreignId('referral_code_id')->constrained()->onDelete('cascade');

            // Status komisi untuk si Rina
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');

            $table->timestamp('completed_at')->nullable(); // Kapan Rina dapat komisinya

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_relationships');
    }
};
