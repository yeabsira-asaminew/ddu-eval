@extends('layouts.app')

@section('title', 'Leave Request')


@section('content')
<div class="container">
    <h2>Create Leave Request</h2>

    <form action="{{ route('leave.store') }}" method="POST">
        @csrf

        {{-- Select employee - FIXED: Using select instead of input+datalist --}}
        <div class="form-group">
            <label for="employee_code">Select Employee:</label>
            <select class="form-control" id="employee_code" name="employee_code" required>
                <option value="">-- Choose Employee --</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->employee_code }}" 
                        {{ old('employee_code') == $employee->employee_code ? 'selected' : '' }}>
                        {{ $employee->employee_code }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
            @error('employee_code')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Reason --}}
        <div class="form-group">
            <label for="reason">Reason for Leave:</label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required
                placeholder="Explain why leave is needed">{{ old('reason') }}</textarea>
            @error('reason')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Approvers --}}
        <div class="form-group">
            <label for="recipients">Approvers:</label>
            <select name="recipients[]" id="recipients" class="form-control" multiple required>
                <option value="">-- Select Approvers --</option>
                @foreach ($users as $user)
                    @if($user->employee)
                        <option value="{{ $user->id }}" 
                            {{ in_array($user->id, old('recipients', [])) ? 'selected' : '' }}>
                            {{ $user->employee->employee_code }} - {{ $user->employee_full_name }}
                        </option>
                    @else
                        <option value="{{ $user->id }}"
                            {{ in_array($user->id, old('recipients', [])) ? 'selected' : '' }}>
                            {{ $user->name }} (No Employee Record)
                        </option>
                    @endif
                @endforeach
            </select>
           <!-- <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple approvers</small> -->
            @error('recipients')
            
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
    </form>
</div>

<style>
#recipients {
    height: 150px;
}
</style>
@endsection