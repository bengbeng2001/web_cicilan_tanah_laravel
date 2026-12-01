<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->enum('jenis', ['cash', 'dp', 'angsuran']);
            $table->unsignedInteger('urutan');
            $table->date('jatuh_tempo');
            $table->bigInteger('nominal')->unsigned();
            $table->bigInteger('denda_berjalan')->unsigned()->default(0);
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas'])->default('belum_bayar');
            $table->timestamps();

            $table->unique(['pemesanan_id', 'urutan']);
            $table->index(['status', 'jatuh_tempo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
