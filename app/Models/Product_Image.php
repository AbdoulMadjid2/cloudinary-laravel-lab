<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product__Image extends Model
{

    protected $table = 'product__images'; // <-- IMPORTANT
    protected $fillable = ['product_id', 'image_url', 'public_id'];
        public function products()
        {
            return $this->belongsTo(Product::class, 'product_id');
        }
}
