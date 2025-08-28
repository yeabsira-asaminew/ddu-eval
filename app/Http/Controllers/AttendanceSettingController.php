<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\Request;

class AttendanceSettingController extends Controller
{
    public function index()
    {
        $settings = AttendanceSetting::first();
        return view('attendance.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = AttendanceSetting::firstOrNew();
        $settings->morning_entry = $request->morning_entry;
        $settings->afternoon_entry = $request->afternoon_entry;
        $settings->grace_time = $request->grace_time;
        $settings->exception_days = json_encode($request->exception_days ?? []);
        $settings->save();

        return back()->with('success', 'Settings updated!');
    }
}
