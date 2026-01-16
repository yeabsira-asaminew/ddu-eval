@extends('layouts.app')

@section('title', 'Survey Templates')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Survey Templates</h1>
        <a href="{{ route('survey-templates.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Template
        </a>
    </div>

    <div class="row">
        @foreach($templates as $template)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title">{{ $template->title }}</h5>
                        <span class="badge bg-{{ $template->is_active ? 'success' : 'secondary' }}">
                            {{ $template->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <p class="card-text text-muted">{{ Str::limit($template->description, 100) }}</p>
                    
                    <div class="d-flex mb-3">
                        <span class="me-3">
                            <i class="fas fa-layer-group"></i> {{ $template->sections_count }} sections
                        </span>
                        <span>
                            <i class="fas fa-question-circle"></i> {{ $template->questions_count }} questions
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('survey-templates.edit', $template) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('template-analytics', $template) }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-chart-bar"></i> Analytics
                        </a>
                        <a href="{{ route('responses.by-template', $template) }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-list"></i> Responses ({{ $template->responses_count ?? 0 }})
                        </a>
                    </div>
                </div>
                <div class="card-footer text-muted">
                    Created: {{ $template->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    @if($templates->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
        <h4>No survey templates yet</h4>
        <p class="text-muted">Create your first survey template to get started</p>
        <a href="{{ route('survey-templates.create') }}" class="btn btn-primary">
            Create First Template
        </a>
    </div>
    @endif
</div>
@endsection