@extends('layouts.app')

@section('title', 'Send Notification')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Send Notification</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('notifications.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="type">Type</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="system">System</option>
                                <option value="announcement">Announcement</option>
                                <option value="task">Task</option>
                                <option value="leave_request">Leave Request</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="url">URL (optional)</label>
                            <input type="text" class="form-control" id="url" name="url" placeholder="e.g., /tasks/123">
                        </div>
                        
                        <div class="form-group">
                            <label for="departments">Send to Departments</label>
                            <select multiple class="form-control" id="departments" name="departments[]">
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple departments</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="users">Or Send to Specific Users</label>
                            <select multiple class="form-control" id="users" name="recipients[]">
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple users</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Send Notification</button>
                        <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection