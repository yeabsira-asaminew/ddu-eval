<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Employee;

class UserController extends Controller
{
    public function create() {

        // Get distinct roles from users table
        $roles = User::select('role')
            ->distinct()
            ->pluck('role')
            ->filter()
            ->toArray();

        // If no roles exist yet, provide default options
        if (empty($roles)) {
            $roles = ['superadmin', 'admin'];
        }


        $employees = Employee::orderBy('employee_code')->get();

        return view('auth.create', compact('roles',  'employees'));
    }

    public function searchEmployees(Request $request) {
        $search = $request->get('q');
        $employees = Employee::where('employee_code','like',"%$search%")
            ->orWhereRaw("CONCAT(first_name,' ',middle_name,' ',last_name) LIKE ?", ["%$search%"])
            ->get();

        return response()->json($employees->map(function($emp){
            return [
                'employee_code' => $emp->employee_code,
                'full_name' => $emp->full_name
            ];
        }));
    }

    public function store(Request $request) {
       $validator = Validator::make($request->all(), [
            'employee_code' => 'required|exists:employees,employee_code|unique:users,employee_code',
            'email' => 'nullable|email|unique:users,email',
            'role' => 'required|in:superadmin,admin'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        User::create([
            'employee_code' => $request->employee_code,
            'email' => $request->email,
            'password' => Hash::make('12345678'),
            'role' => $request->role
        ]);

        return redirect()->route('users.create')
            ->with('success', 'User created successfully!');
    
    }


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

    $remember = $request->has('remember');

    if (Auth::attempt([
        'email' => $validated['email'],
        'password' => $validated['password']
    ], $remember)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // First login check → if updated_at is null
        if (is_null($user->updated_at)) {
            return redirect()->route('profile.edit');
        }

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

     public function edit() {
        return view('auth.profile-update');
    }

    public function update(Request $request) {
        $user = Auth::user();

        $request->validate([
            'email' => 'nullable|email|unique:users,email,'.$user->id,
            'password' => 'required|confirmed|min:8',
        ]);

        $user->update([
            'email' => $request->email ?? $user->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::logout();
        return redirect()->route('login')->with('success','Profile updated successfully. Please login again.');
    }
}
