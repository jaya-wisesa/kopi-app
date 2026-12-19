<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Header transaksi penjualan
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi', 30)->unique();
            $table->dateTime('tanggal');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete(); // kasir yang input
            $table->string('nama_pelanggan', 100)->nullable();
            $table->integer('total_item')->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->decimal('bayar', 14, 2)->default(0);
            $table->decimal('kembali', 14, 2)->default(0);
            $table->string('catatan')->nullable();
            $table->timestamps(); // created_at = tanggal create penjualan
        });

        // Detail item transaksi penjualan
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualan')->cascadeOnDelete();
            $table->foreignId('kopi_id')->constrained('kopi')->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('harga', 12, 2);   // harga dari price list saat transaksi
            $table->decimal('subtotal', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_detail');
        Schema::dropIfExists('penjualan');
    }
};
