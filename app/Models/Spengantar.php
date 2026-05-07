<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spengantar extends Model
{
    use HasFactory;
    protected $table = 'pengantar_siswa';
    protected $fillable = [
        'id',
        'nama_siswa',
        'jenjang_pendidikan',
        'tempat_lahir',
        'tanggal_lahir',
        'sekolah',
        'tahun_ajaran',
        'kota',
        'tanggal_daftar',
        'nama_orang_tua',
        'no_hp',
        'email',
        'created_at',
        'updated_at',
    ];
    
}
