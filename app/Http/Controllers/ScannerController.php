<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Models\Employee;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function decode(Request $request)
    {
        try {
            $encrypted = $request->input('code');
            $employee_code = Crypt::decryptString($encrypted);

            $employee = Employee::where('employee_code', $employee_code)->firstOrFail();

            return response()->json([
                'status' => 'success',
                'redirect' => route('feedback.index', $encrypted),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or corrupted QR code.']);
        }
    }
}
