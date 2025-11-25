<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingSeo extends Model
{
    protected $fillable = [
        'title',
        'meta_description',
        'keywords',
        'robots',
    ];
}