<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjaman';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'peminjaman_id',
        'buku_id',
        'jumlah',
        'kondisi',
        'denda_kondisi',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function buku()
    {
        
        return $this->belongsTo(Buku::class, 'buku_id', 'id_buku');
    }
}
