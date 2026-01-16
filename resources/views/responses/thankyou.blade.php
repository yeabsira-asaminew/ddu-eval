@extends('layouts.feedback')

@section('title', 'Thank You')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h1 class="card-title mb-4">Thank You!</h1>
                    <p class="card-text lead mb-4">
                        Your survey response has been successfully submitted.
                        We appreciate you taking the time to provide your feedback.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ url('/') }}" class="btn btn-primary">
                            <i class="fas fa-home"></i> Return to Home
                        </a>
                        @auth
                        <a href="{{ route('responses.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list"></i> View All Responses
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection