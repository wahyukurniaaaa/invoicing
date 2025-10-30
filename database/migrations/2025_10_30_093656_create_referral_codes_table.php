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
        Schema::create('referral_codes', function (Blueprint $table) {
            $table->id();
            // Siapa pemilik kode ini? (Rina)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('referral_program_id')->constrained()->onDelete('cascade');

            $table->string('code')->unique(); // "RINA-A4C3"
            $table->integer('total_uses')->default(0); // Counter

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_codes');
    }
};
