<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images'; // Ensure this matches your table name
    protected $fillable = ['product_id', 'image_path']; // Adjust fields as needed

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
