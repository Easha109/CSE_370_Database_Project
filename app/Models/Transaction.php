<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $primarykey = 'transaction_id';
    public $timestamps = false;

    protected $fillable = [
        'payment_method',
        'purchase_date',
        'amount_paid',
        'delivery_status',
    ];

    public function product_transaction()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity');  // Additional pivot attribute
    }

    public function customer_transaction() //many side of one to many relationship between customer:transaction
    {
        return $this->belongsTo(Customer::class);
    }


}
