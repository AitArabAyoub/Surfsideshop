<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request){
        $query = Product::query();
        $categories = Category::all();
        $productname = $request->input('name');
        $minprice = $request->input('minprice');
        $maxprice = $request->input('maxprice');
        if(!empty($productname)){
            $query->where('name',$productname);
        }
        $categoriesIds = $request->input('categories');
        if(!empty($categoriesIds)){
            $query->whereIn('category_id',$categoriesIds);
        }
        if(!empty($minprice)){
            $query->where('price','>=',$minprice);
        }
        if(!empty($maxprice)){
            $query->where('price','<=',$maxprice);
        }
        $products = $query->get();
        return view('shop.index',compact('products','categories'));
    }
    public function show(Product $product){
        return view('shop.show',compact('product'));
    }
}
