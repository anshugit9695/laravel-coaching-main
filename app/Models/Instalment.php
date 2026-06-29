<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalment extends Model
{
    protected $table  = 'instalment';
    public $timestamps = false;

    public function fee()
    {
        return $this->hasOne(Fee::class, 'inst_id', 'id');
    }
    public function student()
    {
        return $this->belongsTo(Student::class, 'stu_id', 'stu_id');
    }
    protected $fillable = [
        'stu_id',
        'cid',
        'date',
        'amount',
        'remark',
    ];
}
