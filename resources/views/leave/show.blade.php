@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Leave Request</h2>
        </div>
        <div class="card-body">
            {{-- Sender info --}}
            <p>
                <strong>From:</strong>
                @if($senderEmployee)
                    {{ $senderEmployee->full_name }} (Code: {{ $senderEmployee->employee_code }})
                @else
                    {{ $notification->sender->name }} {{-- fallback to user name --}}
                @endif
            </p>

            {{-- Requested-for employee --}}
            @if($requestedEmployee)
                <p>
                    <strong>Requested For:</strong>
                    {{ $requestedEmployee->full_name }} (Code: {{ $requestedEmployee->employee_code }})
                </p>
            @endif

            {{-- Reason --}}
            <p><strong>Reason:</strong></p>
            <div class="border p-3 mb-3 bg-light">
                {!! nl2br(e($notification->message)) !!}
            </div>
            
            {{-- Approve/Reject --}}
            @if(!str_contains($notification->message, '[APPROVED]') && !str_contains($notification->message, '[REJECTED]'))
                <div class="mt-3">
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
                <div class="alert alert-info">
                    You have already responded to this leave request.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
