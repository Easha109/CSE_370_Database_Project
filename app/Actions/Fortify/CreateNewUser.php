<?php

namespace App\Actions\Fortify;

use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input)
    {
        // Validate the input
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:customers'],  // Custom field
            'email' => ['required', 'string', 'email', 'max:255', 'unique:customers'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],  // Must confirm password
            'date_of_birth' => ['required', 'date'], 
            'zip_code' => ['required', 'string', 'max:10'],  // Assuming you have a custom field
            'phone' => ['required', 'string', 'max:15'],     // Custom field
            'address' => ['required', 'string', 'max:255'],  // Custom field
        ])->validate();

        // Create the new customer and return the instance
        return Customer::create([
            'name' => $input['name'],
            'username' => $input['username'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'zip_code' => $input['zip_code'],
            'date_of_birth' => $input['date_of_birth'],  // Custom field
            'phone' => $input['phone'],        // Custom field
            'address' => $input['address'],    // Custom field
        ]);
    }
}