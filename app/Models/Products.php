<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products'; // Ensure this matches your table name
    protected $fillable = ['name', 'desc', 'price', 'qty', 'category_id', 'unit_id', 'active', 'image'];

    // Define the relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Define the relationship with Unit
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
    // Define the relationship with ProductImage (one-to-many)
//     public function images()
//     {
//         return $this->hasMany(ProductImage::class, 'product_id');
//     }
// }
