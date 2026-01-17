<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;
    protected $primaryKey = 'review_id';
    public $timestamps = false;

    protected $fillable = [
        'rating',
        'comment',
    ];

    public function product_review() //many side of one to many relationship between product:review
    {
        return $this->belongsTo(Product::class);
    }

    public function customer_review() //many side of one to many relationship between customer:review
    {
        return $this->belongsTo(Customer::class);
    }

}
