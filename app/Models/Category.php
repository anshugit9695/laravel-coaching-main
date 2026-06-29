<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category2';

    public $timestamps = false;

    protected $fillable = [
        'file',
        'text',
        'courseid',
        'center_id',
        'admin_ids',
    ];
}
