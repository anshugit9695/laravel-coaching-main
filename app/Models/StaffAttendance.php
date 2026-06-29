<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    protected $table = 'staff_attendance';

    public $timestamps = false;

    protected $fillable = [
        'stf_id',
        'date',
        'present',
        'absent',
        'leaves'
    ];
}
