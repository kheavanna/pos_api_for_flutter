<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = ['sale_id', 'product_id', 'quantity', 'unit_price', 'subtotal'];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
    protected static function booted()
    {
        static::creating(function ($item) {
            $product = Products::findOrFail($item->product_id);
            if ($product->qty < $item->quantity) {
                throw new \Exception('មិនមានស្តុកគ្រប់គ្រាន់សម្រាប់ ' . $product->name);
            }
            $product->decrement('qty', $item->quantity);
        });
        static::deleting(function ($item) {
            $product = Products::find($item->product_id);
            if ($product) {
                $product->increment('qty', $item->quantity);
            }
        });
    }
}
