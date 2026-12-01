<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kavlings', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('blok');
            $table->string('nomor');
            $table->decimal('luas_m2', 10, 2);
            $table->bigInteger('harga')->unsigned();
            $table->enum('status', ['tersedia', 'dipesan', 'terjual'])->default('tersedia');
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kavlings');
    }
};
