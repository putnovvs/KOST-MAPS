<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'kos';

    protected $fillable = [
        'user_id',
        'nama_kos',
        'no_wa',
        'tarif_sewa',
        'tipe_kos',
        'latitude',
        'longitude',
        'deskripsi',
        'foto',
        'aturan_kos',
        'status_kamar',
        'status_verifikasi',
    ];

    public function pemilik()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}