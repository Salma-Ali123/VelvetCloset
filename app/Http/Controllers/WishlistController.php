<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * عرض صفحة المفضلة
     */
    public function index()
    {
        $wishlist = Auth::user()->wishlist()->with('product')->get();
        return view('wishlist.index', compact('wishlist'));
    }

    /**
     * إضافة منتج إلى المفضلة
     */
    public function add(Product $product)
    {
        $exists = Wishlist::where('user_id', Auth::id())
                          ->where('product_id', $product->id)
                          ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            return redirect()->back()->with('success', 'Product added to wishlist!');
        }

        return redirect()->back()->with('info', 'Product is already in your wishlist.');
    }

    /**
     * حذف منتج من المفضلة
     */
    public function remove(Product $product)
    {
        Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->delete();

        return redirect()->back()->with('success', 'Product removed from wishlist.');
    }

    /**
     * تبديل الحالة (إضافة/حذف) - يدعم AJAX
     */
    public function toggle(Product $product)
    {
        $wish = Wishlist::where('user_id', Auth::id())
                        ->where('product_id', $product->id)
                        ->first();

        if ($wish) {
            $wish->delete();
            $message = 'Removed from wishlist';
            $status = 'removed';
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            $message = 'Added to wishlist';
            $status = 'added';
        }

        if (request()->ajax()) {
            return response()->json(['message' => $message, 'status' => $status]);
        }

        return redirect()->back()->with('success', $message);
    }
}