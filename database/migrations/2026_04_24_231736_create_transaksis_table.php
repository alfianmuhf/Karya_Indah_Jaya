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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->unsignedBigInteger('id_barang');
            $table->string('nama_pembeli');
            $table->string('telephone');
            $table->text('alamat');
            $table->integer('jumlah_pesanan');
            $table->integer('total_pembayaran');
            $table->date('tanggal_pesanan');
            $table->boolean('status_pembayaran')->default(false); // false = belum lunas, true = lunas
            $table->integer('hutang')->default(0);
            $table->timestamps();

            $table->foreign('id_barang')->references('id_barang')->on('barang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
