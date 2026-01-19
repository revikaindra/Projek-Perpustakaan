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
        Schema::table('users', function (Blueprint $table) {
            // Kita gunakan unsignedInteger agar sama dengan tipe INT di tabel anggota Anda
            $table->unsignedInteger('id_anggota')->nullable()->after('role');

            // Buat relasi foreign key
            $table->foreign('id_anggota')
                ->references('id_anggota')
                ->on('anggota')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_anggota']);
            $table->dropColumn('id_anggota');
        });
    }
};
