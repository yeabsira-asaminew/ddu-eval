@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Create New User</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                         <div class="form-group">
                            <label for="employee_search">Search Employee</label>
                            <select class="form-control select2" id="employee_search" name="employee_code" required
                                    style="width: 100%;">
                                <option value="">Select Employee</option>
                                @if(old('employee_code'))
                                    <option value="{{ old('employee_code') }}" selected>
                                        {{ old('employee_code') }} - {{ old('employee_name') }}
                                    </option>
                                @endif
                            </select>
                            @error('employee_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">
                                Type employee code or name to search. Minimum 2 characters required.
                            </small>
                        </div>
                      
                        
                        <div class="form-group">
                            <label for="email">Email Address </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   placeholder="Enter email address">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>Note:</strong> The default password for new users is <strong>12345678</strong>. 
                            Users will be required to change their password on first login.
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#employee_search').select2({
            placeholder: 'Search by employee code or name...',
            minimumInputLength: 2,
            ajax: {
                url: '{{ route("employees.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        search: params.term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });
    });
</script>
@endsection