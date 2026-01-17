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
        Schema::create('product_transaction', function (Blueprint $table) {
            $table->foreignId('Product_ID')->constrained('products')->references('Product_ID')->onDelete('cascade');
            $table->foreignId('Transaction_ID')->constrained('transactions')->references('Transaction_ID')->onDelete('cascade');
            $table->timestamp('Quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_transaction');
    }
};
