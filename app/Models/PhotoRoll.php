<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoRoll extends Model
{
    protected $table = 'photo_rolls';

    protected $fillable = ['roll', 'year', 'count', 'off_camera'];

    protected $casts = ['off_camera' => 'boolean'];
}
