<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'image',
        'roll_id',
        'name',
        'gender',
        'qualification',
        'id_proof',
        'id_number',
        'mother',
        'father',
        'phone',
        'email',
        'dob',
        'address',
        'joining_date',
        'uid',
        'salary',
        'post',
        'remark',
        'subject',
        'status',
    ];

    public $timestamps = false;

    public function roll()
    {
        return $this->belongsTo(Roll::class, 'roll_id');
    }
}