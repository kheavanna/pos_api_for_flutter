<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            // Link to the main sale
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            // Link to the product
            $table->foreignId('product_id')->constrained('products');

            $table->integer('quantity')->unsigned();
            $table->decimal('unit_price', 10, 2); // Price at the moment of sale
            $table->decimal('subtotal', 10, 2);   // quantity * unit_price
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sale_items');
    }
};
