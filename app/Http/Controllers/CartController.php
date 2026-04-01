<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CartHelper;

class CartController extends Controller
{
    public function index()
    {
        $cart = CartHelper::getCart();
        $total = CartHelper::getTotal();
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $productId)
    {
        CartHelper::add($productId, $request->input('quantity', 1));
        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $productId)
    {
        CartHelper::update($productId, $request->input('quantity'));
        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove($productId)
    {
        CartHelper::remove($productId);
        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }
}