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
        'tipe_kos',
        'tarif_sewa',
        'deskripsi',
        'aturan_kos',
        'latitude',
        'longitude',
        'status_kamar',
        'status_verifikasi',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}