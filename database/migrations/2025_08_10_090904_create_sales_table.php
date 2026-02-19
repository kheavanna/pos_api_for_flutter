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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->dateTime('sale_date')->default(now()); // Date and time of sale
            $table->integer('quantity')->unsigned(); // Quantity sold, non-negative
            $table->decimal('total_amount', 10, 2); // Total amount (e.g., quantity * price)
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete(); // Foreign key to products
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete(); // Foreign key to customers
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
        Schema::dropIfExists('sales');
    }
};
