<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::where('is_featured', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();
        
        // Get latest products
        $latestProducts = Product::with('category')
            ->latest()
            ->take(6)
            ->get();
        
        return view('home', compact('featuredProducts', 'latestProducts'));
    }
}