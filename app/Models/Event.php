<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul','deskripsi','lokasi','tanggal_mulai','tanggal_selesai','waktu','gambar','status'
    ];
}

