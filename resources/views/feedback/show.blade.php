@extends('layouts.app')

@section('title', 'Employee Feedback')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Feedback for {{ $feedback->employee->first_name }} {{ $feedback->employee->middle_name }} {{ $feedback->employee->last_name }}
                    </h6>
                    <div>
                        <span class="badge badge-info p-2">
                            Rating: ⭐ {{ number_format($feedback->rate, 1) }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item list-group-item-action flex-column align-items-start">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">{{ $feedback->reviewer }}</h5>
                               <small>{{ $feedback->created_at->locale('en')->diffForHumans() }}</small>

                            </div>
                            <p class="mb-1 text-muted">{{ $feedback->phone }}</p>
                            <p class="mb-2">{{ $feedback->feedback }}</p>

                            <div class="d-flex align-items-center">
                                <span class="text-warning">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= $feedback->rate ? '' : '-o' }}"></i>
                                    @endfor
                                </span>
                                <small class="ml-2 text-muted">{{ $feedback->created_at->format('M j, Y g:i A') }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            ← Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
