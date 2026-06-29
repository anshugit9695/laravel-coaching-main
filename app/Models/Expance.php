<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expance extends Model
{
    protected $table = 'expance';

    public $timestamps = false;

    protected $fillable = [
        'date',
        'category',
        'description',
        'amount',
        'paid_to',
        'source',
        'payment_mode',
        'remarks',
        'receipt',
        'uid'
    ];
}
