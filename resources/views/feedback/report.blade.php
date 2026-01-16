@extends('layouts.app')

@section('title', 'Feedback Report')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Generate Feedback Report</h6>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('feedback.generatereport') }}" method="POST">
                        @csrf

                        {{-- Period Selection --}}
                        <div class="form-group">
                            <label for="period">Report Period</label>
                            <select class="form-control @error('period') is-invalid @enderror" 
                                    id="period" name="period" required>
                                <option value="">Select Period</option>
                                <option value="week" {{ old('period') == 'week' ? 'selected' : '' }}>Weekly</option>
                                <option value="month" {{ old('period') == 'month' ? 'selected' : '' }}>Monthly</option>
                                <option value="year" {{ old('period') == 'year' ? 'selected' : '' }}>Yearly</option>
                                <option value="total" {{ old('period') == 'total' ? 'selected' : '' }}>Total (All Time)</option>
                            </select>
                            @error('period')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Start Date Selection --}}
                        <div class="form-group" id="dateField">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                   id="start_date" name="start_date" value="{{ old('start_date') }}">
                            @error('start_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">
                                <strong>Report Periods:</strong><br>
                                <strong>Weekly:</strong> Start date to start date + 7 days<br>
                                <strong>Monthly:</strong> Start date to start date + 30 days<br>
                                <strong>Yearly:</strong> Start date to start date + 365 days<br>
                                <strong>Total:</strong> No date required - includes all data
                            </small>
                        </div>

                        {{-- Department Selection --}}
                        <div class="form-group">
                            <label for="departments">Departments (Select one or more)</label>
                            <div class="department-checkboxes" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
                                @foreach($departments as $department)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="departments[]" 
                                               value="{{ $department->id }}" 
                                               id="dept_{{ $department->id }}"
                                               {{ is_array(old('departments')) && in_array($department->id, old('departments')) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="dept_{{ $department->id }}">
                                            {{ $department->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <small class="form-text text-muted">
                                Select one or more departments. If no departments are selected, report will include all departments.
                            </small>
                            @error('departments')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <strong>Color Coding in Report:</strong><br>
                            • <span style="color: #27ae60; font-weight: bold;">Green rows</span> indicate excellent performance (average rating ≥ 4.0)<br>
                            • <span style="color: #c0392b; font-weight: bold;">Red rows</span> indicate needs improvement (average rating ≤ 2.0)<br>
                            • <strong>Department Filter:</strong> Report will only include employees from selected departments
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download"></i> Generate Excel Report
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const periodSelect = document.getElementById('period');
    const dateField = document.getElementById('dateField');

    function toggleDateField() {
        if (periodSelect.value === 'total') {
            dateField.style.display = 'none';
        } else {
            dateField.style.display = 'block';
        }
    }

    // Initial state
    toggleDateField();

    // On change
    periodSelect.addEventListener('change', toggleDateField);

    // Select all departments by default if none are selected
    const departmentCheckboxes = document.querySelectorAll('input[name="departments[]"]');
    const hasSelectedDepartments = Array.from(departmentCheckboxes).some(checkbox => checkbox.checked);
    
    if (!hasSelectedDepartments && departmentCheckboxes.length > 0) {
        // Auto-select all departments if none are selected
        departmentCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
    }
});
</script>

<style>
.department-checkboxes {
    background-color: #f8f9fa;
}
.form-check {
    margin-bottom: 5px;
}
.form-check-input:checked {
    background-color: #4e73df;
    border-color: #4e73df;
}
</style>
@endsection