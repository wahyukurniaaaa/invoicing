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
        Schema::table('teams', function (Blueprint $table) {
            // Ini baris yang Anda inginkan
            $table->decimal('credit_balance', 15, 2)->default(0)->after('company_logo_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            // Ini untuk 'jaga-jaga' jika Anda perlu rollback
            $table->dropColumn('credit_balance');
        });
    }
};
