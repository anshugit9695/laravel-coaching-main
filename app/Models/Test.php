<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $table = 'test';

    public $timestamps = false;

    protected $fillable = [
        'test_name',
        'paper_code',
        'minus',
        'date',
        'time',
        'semester',
        'exam_hrs',
        'question_ids',
        'batch_ids',
        'center_id'
    ];
}
