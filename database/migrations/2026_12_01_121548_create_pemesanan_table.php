<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('kavling_id')->constrained('kavlings')->restrictOnDelete();
            $table->enum('metode', ['cash', 'cicil']);
            $table->bigInteger('harga_terkunci')->unsigned();
            $table->unsignedInteger('dp_persen')->nullable();
            $table->unsignedInteger('tenor_bulan')->nullable();
            $table->bigInteger('nominal_angsuran')->unsigned()->nullable();
            $table->enum('status', ['menunggu_pembayaran', 'aktif', 'lunas', 'dibatalkan'])->default('menunggu_pembayaran');
            $table->date('tgl_pesan');
            $table->text('alasan_batal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
