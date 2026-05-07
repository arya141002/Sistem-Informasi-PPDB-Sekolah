<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;
    protected $table = 'branchs';
    protected $fillable = [
        'title',
        'npsn',
        'subject',
        'address',
        'phone',
        'map_location',
    ];

    public function brochures()
    {
        return $this->hasMany(Brochure::class);
    }
    public function admins()
    {
        return $this->hasMany(Admin::class);
    }
    
}
