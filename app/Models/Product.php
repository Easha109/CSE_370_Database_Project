<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $primaryKey = 'product_id';
    public $timestamps = false;

    protected $fillable = [
        'product_name',
        'category',
        'price',
        'stock',
        'description',
        'supplier',
    ];

    protected $casts = [
        'Price' => 'decimal:2',
        'Stock' => 'integer',
    ];

    public function cart_product() // many to many relationship between product:cart
    {
        return $this->belongsToMany(Cart::class)
                    ->withPivot('quantity');  // Additional pivot attribute
    }

    public function transaction_product() //many to many relationship between product:transactions
    {
        return $this->belongsToMany(Transaction::class)
                    ->withPivot('quantity');  // Additional pivot attribute
    }

    public function review_product() //one side of one to many relationship between product:review
    {
        return $this->hasMany(Review::class); 
    }


}