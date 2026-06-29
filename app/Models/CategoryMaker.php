<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryMaker extends Model
{
    protected $table = 'category';

    public $timestamps = false;

    protected $fillable = [
        'file', // Image file path
        'text', // Category Name
    ];
}
