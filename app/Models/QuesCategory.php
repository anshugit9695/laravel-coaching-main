<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuesCategory extends Model
{
    protected $table = 'quescategory';

    public $timestamps = false;

    protected $fillable = [
        'qcategory'
    ];
}
