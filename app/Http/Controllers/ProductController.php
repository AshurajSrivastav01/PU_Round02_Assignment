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

        // Get the total number of items in cart item table
        $cartItemCount = 0;
        $count  = CartItem::count();
        $cartItemCount = $count;

        $cart = Cart::with('items')
        ->where('user_id', 1)
        ->first();

        return view('product.list', compact('products', 'cartItemCount', 'cart'));
    }
}
