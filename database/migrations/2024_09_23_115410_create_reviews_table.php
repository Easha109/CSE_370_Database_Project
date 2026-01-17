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
        Schema::create('reviews', function (Blueprint $table) {
            $table->foreignId('Product_ID')->constrained('products')->references('Product_ID')->onDelete('cascade'); 
            $table->foreignId('Customer_ID')->constrained('customers')->references('Customer_ID')->onDelete('cascade'); 
            $table->bigIncrements('Review_ID');
            $table->tinyInteger('Rating'); //change this to be a number between 0-5
            $table->string('Comment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
