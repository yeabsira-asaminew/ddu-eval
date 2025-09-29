<?php
// File: app/Http/Controllers/LeaveController.php
namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
public function create()
{
    $employees = Employee::select('employee_code', DB::raw("CONCAT(first_name, ' ', last_name) as full_name"))->get();
    $users = User::all();

    return view('leave.create', compact('employees', 'users'));
}

    /*
    public function create()
{
    $users = User::all(); 
    $employees = Employee::select('employee_code', 'full_name')->get(); 
    return view('leave.create', compact('users', 'employees'));
}
*/
public function store(Request $request)
{
    $request->validate([
        'reason' => 'required|string|max:500',
        'recipients' => 'required|array',
        'employee_code' => 'required|exists:employees,employee_code',
    ]);

    DB::transaction(function () use ($request) {
        // Create a notification for each recipient
        foreach ($request->recipients as $recipientId) {
            $notification = Notification::create([
                'sender_id' => auth()->id(),
                'recipient_id' => $recipientId,
                'type' => 'leave',
                'title' => 'Leave Request for Employee ' . $request->employee_code,
                'message' => $request->reason,
                'status' => 'unread',
                'employee_code' => $request->employee_code, // save employee being requested for
            ]);

            // Update URL to point to the leave approval page
            $notification->update([
                'url' => route('leave.show', $notification->id)
            ]);
        }
    });

    return redirect()->route('notifications.index')
                     ->with('success', 'Leave request submitted successfully.');
}


    public function show($id)
{
    $notification = Notification::findOrFail($id);

    if ($notification->recipient_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // Mark as read
    if ($notification->status === 'unread') {
        $notification->update([
            'status' => 'read',
            'read_at' => now()
        ]);
    }

    // Sender: find employee using user_id = sender_id
    $senderEmployee = Employee::where('id', $notification->sender_id)->first();

    // Requested-for employee
    $requestedEmployee = Employee::where('employee_code', $notification->employee_code)->first();

    return view('leave.show', compact('notification', 'senderEmployee', 'requestedEmployee'));
}


   public function approve($id)
{
    $notification = Notification::findOrFail($id);

    if ($notification->recipient_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    DB::transaction(function () use ($notification) {
        // Update the notification to indicate approval
        $notification->update([
            'message' => $notification->message . "\n\n[APPROVED]",
        ]);

        // Fetch the employee_code from the notification and update employee table
        if (!empty($notification->employee_code)) {
            Employee::where('employee_code', $notification->employee_code)
                ->update(['on_leave' => 1]);
        }
    });

    return redirect()->route('notifications.index')
                     ->with('success', 'Leave request approved.');
}

public function reject($id)
{
    $notification = Notification::findOrFail($id);

    if ($notification->recipient_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    DB::transaction(function () use ($notification) {
        // Update the notification to indicate rejection
        $notification->update([
            'message' => $notification->message . "\n\n[REJECTED]",
        ]);

        // If rejected, make sure the employee on_leave is reset (optional)
        if (!empty($notification->employee_code)) {
            Employee::where('employee_code', $notification->employee_code)
                ->update(['on_leave' => 0]);
        }
    });

    return redirect()->route('notifications.index')
                     ->with('success', 'Leave request rejected.');
}

}