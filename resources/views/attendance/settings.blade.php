@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Attendance Settings</h3>
    <form method="POST" action="{{ route('attendance.settings.update') }}">
        @csrf
        <div class="form-group">
            <label>Morning Entry Time</label>
            <input type="time" name="morning_entry" class="form-control" value="{{ $settings->morning_entry ?? '' }}">
        </div>

        <div class="form-group">
            <label>Afternoon Entry Time</label>
            <input type="time" name="afternoon_entry" class="form-control" value="{{ $settings->afternoon_entry ?? '' }}">
        </div>

        <div class="form-group">
            <label>Grace Time (minutes)</label>
            <input type="number" name="grace_time" class="form-control" value="{{ $settings->grace_time ?? 15 }}">
        </div>

        <div class="form-group">
            <label>Exception Days</label>
            <div class="row">
                @foreach(['friday_morning','friday_afternoon','saturday_morning','saturday_afternoon','sunday_morning','sunday_afternoon'] as $day)
                    <div class="col-md-4">
                        <label>
                            <input type="checkbox" name="exception_days[{{ $day }}]" 
                            {{ isset($settings->exception_days) && in_array($day, (array) $settings->exception_days) ? 'checked' : '' }}>
                            {{ ucfirst(str_replace('_',' ',$day)) }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <button class="btn btn-primary">Save Settings</button>
    </form>
</div>
@endsection
