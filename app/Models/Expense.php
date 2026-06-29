<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $table = 'expance';

    protected $fillable = [
        'uid',
        'amount',
        'description',
    ];
}
