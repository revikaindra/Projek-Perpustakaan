<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::dropIfExists('ratings');

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();

            // Keduanya diubah menjadi unsignedInteger agar cocok dengan increments
            $table->unsignedInteger('buku_id');
            $table->unsignedInteger('anggota_id');

            $table->integer('skor');
            $table->text('ulasan')->nullable();
            $table->timestamps();

            // Relasi ke tabel buku
            $table->foreign('buku_id')->references('id_buku')->on('buku')->onDelete('cascade');

            // Relasi ke tabel anggota
            $table->foreign('anggota_id')->references('id_anggota')->on('anggota')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
