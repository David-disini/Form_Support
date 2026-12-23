<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKendala extends Model
{
    protected $table = 'laporan_kendala';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'deskripsi',
        'status',
        'tanggapan_admin',
    ];

    public function users()
    {
        return $this->belongsTo(Users::class, 'user_id');
    }
}
