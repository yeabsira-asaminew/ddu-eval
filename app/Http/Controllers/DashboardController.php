<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        $user = Auth::user();
        
        if (!$user || $user->role !== 'admin') {
            Auth::logout();
            return redirect()->route('show.login')
                           ->withErrors(['access' => 'Unauthorized access.']);
        }
*/
        return view('dashboard.index');
    }
}