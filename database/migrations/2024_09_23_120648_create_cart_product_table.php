<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart_product', function (Blueprint $table) {
            $table->foreignid('cart_id')->constrained('carts')->references('cart_id')->ondelete('cascade');
            $table->foreignid('product_id')->constrained('products')->references('product_id')->ondelete('cascade');
            $table->biginteger('quantity')->default(0); //extra atrribute
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_product');
    }
};
