<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        $available = ['en', 'am', 'om', 'so'];
        
        if (in_array($locale, $available)) {
            // Store in session
            session(['locale' => $locale]);
            
            // Create cookie that lasts for 1 year
            $cookie = cookie('locale', $locale, 60 * 24 * 365);
            
            // Redirect back with the cookie
            return redirect()->back()->withCookie($cookie);
        }
        
        return redirect()->back();
    }
}