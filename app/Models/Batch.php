<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $table = 'batch';

    protected $fillable = [
        'uid',
        'course',
        'name',
        'start_date',
        'end_date',
    ];
}
