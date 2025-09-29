@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Leave Request</h2>
    <form action="{{ route('leave.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="employee_code">Select Employee:</label>
            <select class="form-control" id="employee_code" name="employee_code" required>
                <option value="">-- Choose Employee --</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->employee_code }}">
                        {{ $employee->employee_code }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="reason">Reason for Leave:</label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required placeholder="Explain why leave is needed"></textarea>
        </div>

        <div class="form-group">
            <label for="recipients">Notify To (Approvers):</label>
            <select multiple class="form-control" id="recipients" name="recipients[]" required>
                @foreach($users as $user)
                    @if($user->id != auth()->id())
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->department->name ?? 'No Department' }})</option>
                    @endif
                @endforeach
            </select>
            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple recipients</small>
        </div>

        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
    </form>
</div>
@endsection
