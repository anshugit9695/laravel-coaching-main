<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'wallet_new';

    public $timestamps = false;

    // Student Relation
    public function studentData()
    {
        return $this->belongsTo(Student::class, 'stu_id', 'stu_id');
    }

    // Course Relation
    public function courseData()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    // Centre Relation
    public function centreData()
    {
        return $this->belongsTo(Centre::class, 'uid', 'id');
    }
}
