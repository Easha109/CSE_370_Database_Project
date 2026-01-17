<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $primaryKey = 'Cart_ID';
    public $timestamps = false;
    
    protected $fillable = [
        'delivery_status',
        'delivery_charge'
    ];

    public function product_cart()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('Quantity');  // Additional pivot attribute
    }

    public function customer_cart()
    {
        return $this->belongsTo(Customer::class, 'Customer_ID', 'Customer_ID');  // A Cart belongs to one Customer
    }

}
