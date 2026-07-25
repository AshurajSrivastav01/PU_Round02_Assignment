<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        // For now use static user id = 1
        $userId = 1;

        // Get the cart for the user
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return view('cart.index', ['cartItems' => [], 'finalAmount' => 0]);
        }

        // Get the cart items for the cart
        $cartItems = CartItem::where('cart_id', $cart->id)->get();
        $cartItems->load('product');

        return view('cart', ['cartItems' => $cartItems, 'finalAmount' => $cart->final_amount]);
    }

    public function add(Product $product)
    {
        // Check if the cart is present for the user then update the finale_amount value by updating it else create a new cart and add the product to it
        // Create Cart and for now insert 1 as user id
        // For now use static user id = 1
        $userId = 1;

        // Check if cart exists
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {

            // Create new cart
            $cart = Cart::create([
                'user_id'      => $userId,
                'final_amount' => $product->price,
            ]);
        }else{
            // Update the final amount of the cart
            $cart->final_amount += $product->price;
            $cart->save();
        }


        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // If item is present in cart then increase the quantity by 1
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price,
            ]);
        }

        return redirect()->back()->with('success', 'Product added to cart successfully.');
    }

    private function updateCartTotal($cart)
    {
        $total = $cart->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $cart->update([
            'final_amount' => $total
        ]);
    }

    public function increase(CartItem $cartItem)
    {
        $cartItem->increment('quantity');

        $this->updateCartTotal($cartItem->cart);

        return back()->with('success', 'Quantity updated successfully.');
    }

    public function decrease(CartItem $cartItem)
    {
        if ($cartItem->quantity > 1) {

            $cartItem->decrement('quantity');

        } else {

            $cartItem->delete();

        }

        $this->updateCartTotal($cartItem->cart);

        return back()->with('success', 'Quantity updated successfully.');
    }

    public function destroy(CartItem $cartItem)
    {
        $cart = $cartItem->cart;

        $cartItem->delete();

        $this->updateCartTotal($cart);

        return back()->with('success', 'Product removed from cart.');
    }
}
