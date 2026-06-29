<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';

    public $timestamps = false;

    protected $fillable = [
        'subject',
        'body',
        'sender_id',
        'cid',
        'sid',
        'seen'
    ];
    public function student()
    {
        return $this->belongsTo(Student::class, 'sid', 'stu_id');
    }
}
