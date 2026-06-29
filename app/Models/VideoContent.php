<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoContent extends Model
{
    protected $table = 'category3';

    public $timestamps = false;

    protected $fillable = [
        'file',      // Video slug/link
        'text',      // Video Title
        'admin_ids', // Assigned center IDs
        'center_id', // Center ID
    ];
}
