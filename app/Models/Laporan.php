<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
   protected $fillable = [
    'user_id',
    'kategori',
    'judul',
    'deskripsi',
    'foto',
    'lokasi',
    'latitude',
    'longitude',
    'status',
    ];
}
