<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'branch',
        'phone',
        'address',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
