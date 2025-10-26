@extends('layouts.app')

@section('title', 'Leave Approval')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Leave Request</h2>
        </div>
        <div class="card-body">
            {{-- Requester info (the user who submitted the request) --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Requested By:</strong><br>
                    @if($senderEmployee)
                        {{ $senderEmployee->first_name }} 
                        {{ $senderEmployee->middle_name ? $senderEmployee->middle_name . ' ' : '' }}
                        {{ $senderEmployee->last_name }}
                        ({{ $senderEmployee->employee_code }})
                    @else
                        {{ $sender->name ?? 'Unknown User' }}
                        @if($sender && $sender->employee_code)
                            ({{ $sender->employee_code }})
                        @endif
                    @endif
                </div>
                
                {{-- Requested-for employee --}}
                <div class="col-md-6">
                    <strong>Requested For:</strong><br>
                    @if($requestedEmployee)
                        {{ $requestedEmployee->first_name }} 
                        {{ $requestedEmployee->middle_name ? $requestedEmployee->middle_name . ' ' : '' }}
                        {{ $requestedEmployee->last_name }}
                        ({{ $requestedEmployee->employee_code }})
                    @else
                        Employee {{ $notification->employee_code }} (Not Found)
                    @endif
                </div>
            </div>

            {{-- Reason --}}
            <div class="mb-3">
                <strong>Reason for Leave:</strong>
                <div class="border p-3 bg-light rounded">
                    {!! nl2br(e($notification->message)) !!}
                </div>
            </div>
            
            {{-- Request Date --}}
            <div class="mb-3">
                <strong>Request Date:</strong>
                {{ $notification->created_at->format('F j, Y \a\t g:i A') }}
            </div>
            
            {{-- Approve/Reject --}}
            @if(!str_contains($notification->message, '[APPROVED]') && !str_contains($notification->message, '[REJECTED]'))
                <div class="mt-4">
                    <form action="{{ route('leave.approve', $notification->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>
                    <form action="{{ route('leave.reject', $notification->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                </div>
            @else
                <div class="alert alert-info mt-3">
                    You have already responded to this leave request.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection