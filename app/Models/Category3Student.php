<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category3Student extends Model
{
    protected $table = 'category3_students';

    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'category3_id',
        'student_ids'
    ];
}
