<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        // Filter by category if specified
        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Sort functionality
        if ($request->has('sort')) {
            switch($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();

        $wishlistIds = [];
        if (Auth::check()) {
            $wishlistIds = Auth::user()->wishlist()->pluck('product_id')->toArray();
        }
        return view('products.index', compact('products', 'categories', 'wishlistIds'));
    }

    public function show(Product $product)
    {
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();
        
        $inWishlist = false;
        if (Auth::check()) {
            $inWishlist = Auth::user()->wishlist()->where('product_id', $product->id)->exists();
        }

        return view('products.show', compact('product', 'relatedProducts', 'inWishlist'));
    }

    public function category(Category $category)
    {
        $products = $category->products()
            ->with('category')
            ->latest()
            ->paginate(12);
            
        $categories = Category::withCount('products')->get();
        $wishlistIds = [];
        if (Auth::check()) {
            $wishlistIds = Auth::user()->wishlist()->pluck('product_id')->toArray();
        }
        return view('products.index', compact('products', 'categories', 'category', 'wishlistIds'));
    }
}