<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Course;
use Illuminate\Database\Eloquent\Model;

class Student extends Authenticatable
{

    public $timestamps = false;
    protected $primaryKey = 'stu_id';
    protected $fillable = [
        'name',
        'id_proof',
        'aadhar_no',
        'dob',
        'guardian_type',
        'guardian_name',
        'mother_name',
        'gender',
        'address',
        'mobile',
        'guardian_mobile',
        'qualification',
        'session',
        'course',
        'centre_id',
        'joining_date',
        'email',
        'password',
        'remark',
        'image',
        'upload_id',
        'educational_proof',
        'status'
    ];

    // Course Relation
    public function courseData()
    {
        return $this->belongsTo(Course::class, 'course', 'id');
    }
    // Centre Relation
    public function centreData()
    {
        return $this->belongsTo(centre::class, 'uid', 'id');
    }

    public function instalments()
    {
        return $this->hasMany(Instalment::class, 'stu_id', 'stu_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'batch_id');
    }
}
