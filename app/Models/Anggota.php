<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $primaryKey = 'id_anggota';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_hp',
        'status_aktif',
    ];

    protected $hidden = ['password'];

    // Tambahkan relasi ini
    public function user()
    {
        return $this->hasOne(User::class, 'id_anggota', 'id_anggota');
    }
}
