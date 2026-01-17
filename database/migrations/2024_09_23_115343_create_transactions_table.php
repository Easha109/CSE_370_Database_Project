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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('Transaction_ID'); //primary
            $table->foreignId('Customer_ID')->constrained('customers')->references('Customer_ID')->onDelete('cascade'); 
            $table->string('Payment_Method');
            $table->date('Purchase_Date');
            $table->decimal('Amount_Paid', 10, 2);
            $table->string('Delivery_Status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
