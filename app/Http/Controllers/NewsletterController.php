<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        
        // Add your newsletter subscription logic here
        // e.g., save to database, send to Mailchimp, etc.
        
        return redirect()->back()->with('success', 'Thanks for subscribing! Check your inbox for updates.');
    }
}
