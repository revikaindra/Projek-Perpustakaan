<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    
    protected $table = 'ratings';

    protected $fillable = ['buku_id', 'anggota_id', 'skor', 'ulasan'];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id', 'id_anggota');
    }
}
