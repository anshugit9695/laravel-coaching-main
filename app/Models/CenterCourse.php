<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CenterCourse extends Model
{
    protected $table = 'center_courses';

    public $timestamps = false;

    protected $guarded = [];

    protected $fillable = [
        'center_id',
        'course_id',
        'status',
        'new_fees',
        'course_fees',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
