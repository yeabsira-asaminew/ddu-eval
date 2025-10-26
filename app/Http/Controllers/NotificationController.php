<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class NotificationController extends Controller
{

   public function __construct()
{
    $this->middleware('auth');
}
    public function index()
    {
        $notifications = auth()->user()->receivedNotifications()
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        
        return view('notifications.index', compact('notifications'));
    }

    public function create()
    {
        $departments = Department::all();
        $users = User::all(); // Changed from Employee to User
        return view('notifications.create', compact('departments', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'url' => 'nullable|string|max:255',
            'recipients' => 'nullable|array',
            'departments' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request) {
            $recipientIds = [];
            
            // Get individual recipients
            if ($request->has('recipients')) {
                $recipientIds = array_merge($recipientIds, $request->recipients);
            }
            
            // Get department recipients
            if ($request->has('departments')) {
                foreach ($request->departments as $departmentId) {
                    $department = Department::find($departmentId);
                    $departmentRecipients = $department->users->pluck('id')->toArray();
                    $recipientIds = array_merge($recipientIds, $departmentRecipients);
                }
            }
            
            // Remove duplicates
            $recipientIds = array_unique($recipientIds);
            
            // Create a notification for each recipient
            foreach ($recipientIds as $recipientId) {
                Notification::create([
                    'sender_id' => auth()->id(),
                    'recipient_id' => $recipientId,
                    'type' => $request->type,
                    'title' => $request->title,
                    'message' => $request->message,
                    'url' => $request->url,
                    'status' => 'unread',
                ]);
            }
        });

        return redirect()->route('notifications.index')
                         ->with('success', 'Notification sent successfully.');
    }

    public function show(Notification $notification)
    {
        // Check if the authenticated user is the recipient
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
        
        return view('notifications.show', compact('notification'));
    }

    public function markAllAsRead()
    {
        auth()->user()->receivedNotifications()
            ->where('status', 'unread')
            ->update([
                'status' => 'read',
                'read_at' => now()
            ]);
        
        return back()->with('success', 'All notifications marked as read.');
    }
}