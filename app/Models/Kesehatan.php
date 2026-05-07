<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kesehatan extends Model
{
    use HasFactory;
    protected $table = 'kesehatan';
    protected $fillable = [
        'student_id',
        'emergencyname',
        'emergencyphone',
        'dokter',
        'rumahsakit',
        'emergencyname1',
        'emergencyphone1',
        'dokter1',
        'rumahsakit1',
        'bcg',
        'hepatitisA',
        'hepatitisB',
        'mmr',
        'dtp',
        'influenza',
        'polio',
        'campak',
        'imunisasi_lain',
        'food_allergy',
        'medicine_allergy',
        'other_allergy',
        'alergindesc',
        'golongan_darah',
        'kacamata',
        'rightEyeglasses',
        'leftEyeglasses',
        'hearing',
        'rightHearing',
        'leftHearing',
        'pregnanMedicine',
        'penyakitkehamilan',
        'usiakehamilan',
        'prosespersalinan',
        'beratlahir',
        'panjanglahir',
        'studentMedicine',
        'student_medicinedesc',
        'surgery',
        'operasidesc',
        'hospitalized',
        'rawat_inapdesc',
        'previousDisease',
        'penyakitanandadesc',
        'penyakitkeluarga',
        'kotasign',
        'datesign',
        'namesign',
    ];
}
