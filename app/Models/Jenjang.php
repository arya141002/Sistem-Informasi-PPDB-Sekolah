<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jenjang extends Model
{
    use HasFactory;
    protected $table = 'jenjang_pendidikan';
    protected $fillable = [
        'id',
        'kode',
        'nama',
        'created_at',
        'updated_at'
    ];
}
