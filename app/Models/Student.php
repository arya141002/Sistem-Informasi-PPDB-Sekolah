<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $table = 'student';
    protected $fillable = [
        'id',
        'kode_regist',
        'nama_siswa',
        'nama_panggilan',
        'nik',
        'gender',
        'jalur',
        'jenjang',
        'sekolah',
        'tempat_lahir',
        'tanggal_lahir',
        'lingkar_kepala',
        'agama',
        'berat_badan',
        'tinggi_badan',
        'anak_ke',
        'tahun_ajaran',
        'status_anak',
        'jmlh_kandung',
        'adik_kandung',
        'kakak_kandung',
        'jmlh_tiri',
        'adik_tiri',
        'kakak_tiri',
        'jmlh_angkat',
        'adik_angkat',
        'kakak_angkat',
        'alamat',
        'bahasa_harian',
        'bahasa_lain',
        'live_with',
        'asal_sekolah',
        'jarak',
        'nama_orang_tua',
        'no_hp',
        'email',
        'absenschool',
        'absenschooldesc',
        'terapi',
        'terapidesc',
        'user_id',
        'exp_kode',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'sekolah');
    }
    
    public function school_year()
    {
        return $this->belongsTo(SchoolYear::class, 'tahun_ajaran');
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class, 'jenjang_id');
    }

    public function parents()
    {
        return $this->hasMany(Parents::class, 'student_id'); // ini penting!
    }

}
