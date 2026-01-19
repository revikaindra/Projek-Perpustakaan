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
    Schema::create('pengembalian', function (Blueprint $table) {
        $table->increments('id_pengembalian');
        $table->integer('peminjaman_id')->unsigned();
        $table->date('tanggal_kembali');
        $table->integer('denda')->default(0);
        $table->timestamps();

        $table->foreign('peminjaman_id')->references('id_peminjaman')->on('peminjaman')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
