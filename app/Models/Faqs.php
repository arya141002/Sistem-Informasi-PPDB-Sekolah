<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faqs extends Model
{
    use HasFactory;
    protected $table = 'f_a_q_s';
    protected $fillable = [
        'target',
        'label',
        'expanded',
        'question',
        'question_id',
        'answer',
        'answer_id',
        'status',
        'created_by',
        'updated_by',
    ];
}
