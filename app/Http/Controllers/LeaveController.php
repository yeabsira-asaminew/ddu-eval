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
    // Fetch employees with individual fields for better control
    $employees = Employee::select(
        'employee_code',
        'first_name',
        'middle_name',
        'last_name'
    )->get()->map(function($employee) {
        // Build full name manually with NULL checks
        $nameParts = array_filter([
            $employee->first_name,
            $employee->middle_name, 
            $employee->last_name
        ]);
        
        $employee->full_name = !empty($nameParts) 
            ? implode(' ', $nameParts)
            : 'Employee ' . $employee->employee_code;
            
        return $employee;
    });

    // Fetch approvers (users who can log in) with their employee details
    $users = User::where('id', '!=', auth()->id())
        ->with(['employee' => function($query) {
            $query->select('employee_code', 'first_name', 'middle_name', 'last_name');
        }])
        ->get()
        ->map(function($user) {
            // Build full name from employee record
            if ($user->employee) {
                $nameParts = array_filter([
                    $user->employee->first_name,
                    $user->employee->middle_name,
                    $user->employee->last_name
                ]);
                
                $user->employee_full_name = !empty($nameParts) 
                    ? implode(' ', $nameParts)
                    : 'Employee ' . $user->employee->employee_code;
            } else {
                $user->employee_full_name = 'No Employee Record';
            }
            
            return $user;
        });

    return view('leave.create', compact('employees', 'users'));
}

public function store(Request $request)
{
    $request->validate([
        'reason'        => 'required|string|max:500',
        'employee_code' => 'required|exists:employees,employee_code',
        'recipients'    => 'required|array|min:1',
    ]);

    DB::transaction(function () use ($request) {
        foreach ($request->recipients as $recipientId) {
            $notification = Notification::create([
                'sender_id'     => auth()->id(),              
                'recipient_id'  => $recipientId,              
                'employee_code' => $request->employee_code,   
                'type'          => 'leave',
                'title'         => 'Leave Request',
                'message'       => $request->reason,
                'status'        => 'unread',
                'url'           => '' // will update below
            ]);

            $notification->update([
                'url' => route('leave.show', $notification->id)
            ]);
        }
    });

    return redirect()->route('leave.create')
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

    // Get the sender (user who created the notification)
    $sender = User::find($notification->sender_id);
    
    // Get sender's employee details using employee_code from users table
    $senderEmployee = null;
    if ($sender && $sender->employee_code) {
        $senderEmployee = Employee::where('employee_code', $sender->employee_code)->first();
    }

    // Requested-for employee (the employee the leave is for)
    $requestedEmployee = Employee::where('employee_code', $notification->employee_code)->first();

    return view('leave.show', compact('notification', 'sender', 'senderEmployee', 'requestedEmployee'));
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