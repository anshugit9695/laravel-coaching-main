<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    public $timestamps = false;

    protected $fillable = [
        'date',
        'present',
        'aid',
    ];

    public function centre()
    {
        return $this->belongsTo(Centre::class, 'aid', 'id');
    }
}
