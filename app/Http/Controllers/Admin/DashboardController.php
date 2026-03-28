<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::count();
        $totalContacts = Contact::count();
        $recentOrders = Order::latest()->take(5)->get();
        $recentContacts = Contact::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalContacts',
            'recentOrders',
            'recentContacts'
        ));
    }
}