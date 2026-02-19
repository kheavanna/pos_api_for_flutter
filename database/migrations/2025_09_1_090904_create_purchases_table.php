<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->dateTime('purchase_date')->default(now()); // Date and time of sale
            $table->integer('quantity')->unsigned(); // Quantity sold, non-negative
            $table->decimal('unit_price', 10, 2); // Unit price
            $table->decimal('total_amount', 10, 2); // Total amount (e.g., quantity * price)
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete(); // Foreign key to products
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete(); // Foreign key to customers
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchases');
    }
};
