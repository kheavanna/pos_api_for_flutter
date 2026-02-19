<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchases';
    protected $primaryKey = 'id';
    protected $fillable = ['purchase_date', 'quantity', 'unit_price', 'total_amount', 'product_id', 'supplier_id'];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class, 'supplier_id');
    }

    // protected static function booted()
    // {
    //     static::creating(function ($purchase) {
    //         $product = Products::findOrFail($purchase->product_id);
    //         $product->qty += $purchase->quantity;
    //         $product->save();
    //     });

    //     static::updating(function ($purchase) {
    //         $product = Products::findOrFail($purchase->product_id);
    //         $quantityDifference = $purchase->quantity - $purchase->getOriginal('quantity');
    //         $product->qty -= $quantityDifference;
    //         $product->save();
    //     });

    //     static::deleting(function ($purchase) {
    //         $product = Products::findOrFail($purchase->product_id);
    //         $product->qty -= $purchase->quantity;
    //         $product->save();
    //     });
    // }
}
