<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', true)
            ->orderBy('id', 'desc')
            ->get();

        // Get the count of the item where user id is 1
        $cartItemCount = 0;
        $cart = Cart::where('user_id', 1)->first();

        $count = $cart ? $cart->items()->count() : 0;
        $cartItemCount = $count;

        $cart = Cart::with('items')
        ->where('user_id', 1)
        ->first();

        return view('product.list', compact('products', 'cartItemCount', 'cart'));
    }
}
