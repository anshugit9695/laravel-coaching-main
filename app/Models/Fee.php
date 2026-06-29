<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $table = 'fees';

    protected $guarded = [];
    public $timestamps = false;

    protected $fillable = [
        'inst_id',
        'date',
        'amount',
        'aid',
        'sid',
    ];

    public function student()
    {
        return $this->belongsTo(
            Student::class,
            'sid',
            'stu_id'
        );
    }
}
