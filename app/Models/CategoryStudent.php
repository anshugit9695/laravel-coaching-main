<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryStudent extends Model
{
    protected $table = 'category2_students';

    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'category2_id',
        'student_ids'
    ];
}
