<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletNew extends Model
{
    protected $table = 'wallet_new';

    protected $fillable = [
        'status',
        'uid',
        'image',
        'transection',
        'amount',
        'payment_type',
        'payment_mode',
        'date',
        'isadmin',
        'cen_type'
    ];

    public $timestamps = false;

    public function center()
    {
        return $this->belongsTo(Centre::class, 'uid');
    }
    public function student()
    {
        return $this->belongsTo(Student::class, 'stu_id', 'stu_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
