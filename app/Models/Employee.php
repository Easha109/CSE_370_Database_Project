<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $primaryKey = 'employee_id';
    public $timestamps = false;
    
	protected $fillable = [
        'email',
        'location',
        'start_date',
        'salary',
        'type',
        'designation',
        'name',
        'phone',
        'password',
    ];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}