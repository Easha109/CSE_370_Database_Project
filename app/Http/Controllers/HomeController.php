<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\User;

use App\Models\Customer;

use App\Models\Employee;

use App\Models\Product;

use App\Models\Cart;

class HomeController extends Controller
{
    public function main_page()
{   
    // Check if the user is authenticated
    if (Auth::check()) {
        // Get the authenticated user's email
        $email = Auth::user()->email;

        // Check if the email exists in the employees table
        if (Employee::where('email', $email)->exists()) {  // Removed the semicolon here
            // If the user is an employee, redirect to the admin home page
            return view('admin.home');

        } else {
            // If the user is not an employee, fetch paginated products and cart count
            $user = Auth::user();
            $count = cart::where('customer_id', $user->id)->count();

            // Return the user's home view with the products and cart count
            return view('user.home', compact('count')); /* 'count' */
        }
    } else {
        // If the user is not authenticated, fetch products and return the user home view
        $data = product::paginate(3); // Define $data here for non-authenticated users
        return view('user.home', compact('data'));
    }
}

    public function search(Request $request)

    {
        $search=$request->search;
        if($search=='')
        {
            $data = product::paginate(3);

            return view('user.home',compact('data'));

        }

        $data=product::where('title','Like','%'.$search.'%')->get();

        return view('user.home',compact('data'));
    }

    public function addcart(Request $request, $id)
    {
        if(Auth::id())
        { 
            $user=auth()->user();

            $product=product::find($id);

            $cart=new cart;

            $cart->name=$user->name;

            $cart->phone=$user->phone;

            $cart->address=$user->address;

            $cart->product_title=$product->title;

            $cart->price=$product->price;

            $cart->quantity=$request->quantity;

            $cart->save();


            return redirect()->back()->with('message','Product Added Successfully');
        }
        else
        {
            return redirect('login');
        }


    }

    public function showcart()
    {  
        $user = auth()->user();
        $cart = cart::where('phone', $user->phone);
        /* $count = cart::where('phone',$user->phone)->count(); */
        return view('user.showcart', compact('count'));
    }    
    
    public function deletecart($id)
    {
        $data = cart::find($id);
        $data->delete();
        return redirect()->back()->with('message','Product Removed Successfully');
    }


       
}
