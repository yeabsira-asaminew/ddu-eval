<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $remember = $request->has('remember'); // Check if "Remember Me" was checked

        if (Auth::attempt($validated, $remember)) { // Pass $remember to attempt()
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        throw ValidationException::withMessages([
            'email' => 'Sorry, wrong credentials!'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('show.login');
    }

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }


    /*
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
            'token' => 'required'
        ]);

        $decoded = explode('|', base64_decode($request->token));
        [$email, $token] = $decoded;

        $reset = DB::table('password_resets')->where('email', $email)->first();

        if (!$reset || !Hash::check($token, $reset->token) || Carbon::parse($reset->created_at)->addMinutes(5)->isPast()) {
            return view('auth.token-expired');
        }

        User::where('email', $email)->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where('email', $email)->delete();

        return redirect()->route('login')->with('status', 'Password reset successful!');
    }
    */
}
