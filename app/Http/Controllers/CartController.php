<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function cart(){
        $cart = session()->get('cart',[]);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index',compact('cart','total'));
    }
    public function addToCart($id){
        $cart = session()->get('cart',[]);
        $product = Product::findOrFail($id);
        if(isset($cart[$id])){
            $cart[$id]['quantity']+=1;
        }else{
            $cart[$id] = [
                'id' => $product->id, 
                'title' => $product->name, 
                'price' => $product->price, 
                'quantity' => 1, 
                'image' => $product->image, 
            ];
        }
        session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Product added to cart');
    }
    public function updateItem(Request $request,$id){
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity'] = $request->quantity;
        }
        session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Product Updated Success');

    }
    public function removeItem($id){
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart',$cart);
        }
        return redirect()->back()->with('success', 'Product Updated Success');
    }
    public function clearCart()
    {
        session()->forget('cart');

        return redirect()->back()->with('success', 'Cart cleared successfully');
    }
}
