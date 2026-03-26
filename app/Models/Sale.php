<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['sale_date', 'quantity', 'total_amount', 'product_id', 'customer_id'];

    protected $casts = [
        'sale_date' => 'datetime',
    ];
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    protected static function booted()
    {
        static::creating(function ($sale) {
            $product = Products::findOrFail($sale->product_id);
            if ($product->qty < $sale->quantity) {
                throw new \Exception('មិនមានស្តុកគ្រប់គ្រាន់សម្រាប់ផលិតផលនេះ!');
            }
            $product->qty -= $sale->quantity;
            $product->save();
        });

        static::updating(function ($sale) {
            $product = Products::findOrFail($sale->product_id);
            $quantityDifference = $sale->quantity - $sale->getOriginal('quantity');
            if ($quantityDifference > 0 && $product->qty < $quantityDifference) {
                throw new \Exception('មិនមានស្តុកគ្រប់គ្រាន់សម្រាប់ផលិតផលនេះ!');
            }
            $product->qty -= $quantityDifference;
            $product->save();
        });

        static::deleting(function ($sale) {
            $product = Products::findOrFail($sale->product_id);
            $product->qty += $sale->quantity;
            $product->save();
        });
    }
}
