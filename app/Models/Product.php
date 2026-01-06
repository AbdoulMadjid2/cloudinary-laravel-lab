<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
     protected $fillable = ['name', 'description',
        'image_urls',
        'public_ids'
    ];

    protected $casts = [
        'image_urls' => 'array',
        'public_ids' => 'array',
    ];

}
