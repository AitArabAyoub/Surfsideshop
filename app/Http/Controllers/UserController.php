<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function goDashboard(){
        if(Auth::check() && Auth::user()->user_type === "admin"){
            $products = Product::all();
            $categories = Category::all();
            return view('admin.dashboard',compact('products','categories'));
        }else{
            return view('dashboard');
        }
    }
}
