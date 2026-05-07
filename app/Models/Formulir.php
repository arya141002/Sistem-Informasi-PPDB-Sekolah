<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulir extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_siswa',
        'nama_panggilan',
        'branch_id',
        'jns_kelamin',
        'tmpt_lahir',
        'tgl_lahir',
        'lingkar_kepala',
        'agama',
        'berat_badan',
        'tinggi_badan',
        'anak_ke',
        'status_anak',
        'jumlah_saudara',
        'adik_kandung',
        'kakak_kandung',
        'saudara_tiri',
        'adik_tiri',
        'kakak_tiri',
        'saudara_angkat',
        'adik_angkat',
        'kakak_angkat',
        'alamat',
        'bahasa',
        'bahasa_lain',
        'tinggal_bersama',
        'alamat_tinggal',
        'asal_sekolah',
        'jarak_sekolah',
        'no_hp',
        'email',
        'absen',
        'absen_from',
        'health',
        'health_from',
        'nama_ayah',
        'nama_ibu',
        'tempatlahirayah',
        'tempatlahiribu',
        'tanggallahirayah',
        'tanggallahiribu',
        'pekerjaanayah',
        'pekerjaanibu',
        'alamattinggal',
        'penghasilanayah',
        'penghasilanibu',
        'keteranganayah',
        'keteranganibu',
        'fullnamewali',
        'genderwali',
        'tempatlahirwali',
        'tanggallahirwali',
        'agamawali',
        'pekerjaanwali',
        'alamattinggalwali',
        'penghasilanwali',
        'token',
    ];
    protected $table = 'formulir_ppdb';
}
