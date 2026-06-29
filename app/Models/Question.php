<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';

    public $timestamps = false;

    protected $fillable = [
        'question',
        'option1',
        'option2',
        'option3',
        'option4',
        'correct',
        'mark',
        'questioncategory',
        'date',
        'time',
        'status'
    ];
}
