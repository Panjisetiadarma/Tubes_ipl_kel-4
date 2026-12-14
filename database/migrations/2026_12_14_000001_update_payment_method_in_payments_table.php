<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah data lama 'Kas/Tunai' menjadi 'Transfer Bank' sebelum memperbarui enum/constraint kolom.
        DB::table('payments')
            ->where('payment_method', 'Kas/Tunai')
            ->update(['payment_method' => 'Transfer Bank']);

        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_method', ['Transfer Bank', 'QRIS'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('payments')
            ->where('payment_method', 'QRIS')
            ->update(['payment_method' => 'Transfer Bank']);

        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_method', ['Transfer Bank', 'Kas/Tunai'])->change();
        });
    }
};
