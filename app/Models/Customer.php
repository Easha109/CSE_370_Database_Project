<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;


class Customer extends Authenticatable
{
    use HasFactory;
    protected $primaryKey = 'customer_id';
    protected $table = 'customers';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'username',
        'date_of_birth',
        'zip_code',
        'password',
        'address',
        'name',
        'phone',
    ];


    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    public function review_customer() //one side of one to many relationship between customer:review
    {
        return $this->hasMany(Review::class); 
    }

    public function transaction_customer() //one side of one to many relationship between customer:transaction
    {
        return $this->hasMany(Transaction::class); 
 }

   public function cart_customer()
     {
         return $this->hasOne(Cart::class, 'customer_id', 'customer_id');  // will hold Customer_ID in cart table and look for exactly Customer_ID in customer's table
    }

}