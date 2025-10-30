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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade'); // Voucher ini milik Tim mana

            $table->string('code')->comment('e.g., HEMAT10, DISKON50K');
            $table->boolean('is_active')->default(true);

            // Aturan Diskonnya
            $table->enum('discount_type', ['percent', 'fixed']);
            $table->decimal('discount_value', 15, 2); // 10.00 (utk 10%) or 50000.00 (utk 50rb)

            // Aturan Batasan (Limits)
            $table->timestamp('expires_at')->nullable();     // Batas waktu
            $table->integer('max_uses')->nullable();         // Limit penggunaan total (e.g., 100x)
            $table->integer('current_uses')->default(0);     // Sudah terpakai berapa kali
            $table->integer('max_uses_per_client')->nullable()->default(1); // Limit per klien

            // Audit (dari Trait)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('deleted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Kode voucher harus unik per tim
            $table->unique(['team_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
