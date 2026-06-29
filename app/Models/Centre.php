<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Centre extends Authenticatable
{

    protected $table = 'centres';
    public $timestamps = false;

    // tell laravel auth password column
    // public function getAuthPassword()
    // {
    //     return $this->pass;
    // }
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address'
    ];
}
