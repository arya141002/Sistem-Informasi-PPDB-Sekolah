<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parents extends Model
{
    use HasFactory;

    protected $table = 'parent';

    protected $fillable = [
        'student_id',
        'father_name',
        'mother_name',
        'tmptlahir_ayah',
        'tmptlahir_ibu',
        'tgllahir_ayah',
        'tgllahir_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat',
        'penghasilan_ayah',
        'penghasilan_ibu',
        'ket_ayah',
        'ket_ibu',
        'nama_wali',
        'tmptlahir_wali',
        'tgllahir_wali',
        'gender',
        'agama',
        'pekerjaan_wali',
        'alamat_wali',
        'penghasilan_wali',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

}
