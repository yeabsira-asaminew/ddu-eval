@extends('layouts.feedback')

@section('title', 'Survey Collection System')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center py-5">
        <div class="col-md-6">
            <h1 class="display-4 mb-4">Teacher Feedback Survey System</h1>
            <p class="lead mb-4">
                Collect, analyze, and manage student feedback for teachers with our comprehensive survey platform.
                Create reusable templates, assign surveys to teachers, and gain valuable insights.
            </p>
            <div class="d-flex gap-3">
                <a href="{{ route('survey-templates.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-clipboard-list me-2"></i> Manage Surveys
                </a>
                <a href="{{ route('teachers.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-chalkboard-teacher me-2"></i> View Teachers
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-body text-center p-5">
                    <i class="fas fa-poll fa-5x text-primary mb-4"></i>
                    <h3>Get Started</h3>
                    <p class="text-muted mb-4">
                        Create your first survey template or manage existing ones
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('survey-templates.create') }}" class="btn btn-primary">
                            Create New Survey Template
                        </a>
                        <a href="{{ route('teachers.create') }}" class="btn btn-outline-primary">
                            Add New Teacher
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="row py-5">
        <div class="col-12 text-center mb-5">
            <h2>Key Features</h2>
            <p class="lead text-muted">Everything you need for effective feedback collection</p>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-clone fa-3x text-primary"></i>
                    </div>
                    <h4>Reusable Templates</h4>
                    <p class="text-muted">
                        Create survey templates once and reuse them for multiple teachers and semesters.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-chart-pie fa-3x text-success"></i>
                    </div>
                    <h4>Detailed Analytics</h4>
                    <p class="text-muted">
                        Get comprehensive analytics on response rates, question patterns, and teacher performance.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-user-check fa-3x text-info"></i>
                    </div>
                    <h4>Flexible Question Types</h4>
                    <p class="text-muted">
                        Support for multiple choice, radio buttons, text inputs, and optional "Other" fields.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row py-5 bg-light rounded-3">
        <div class="col-12 text-center mb-4">
            <h2>System Overview</h2>
        </div>
        
        <div class="col-md-3 text-center">
            <h2 class="text-primary display-6">
                {{ \App\Models\SurveyTemplate::count() }}
            </h2>
            <p class="text-muted">Survey Templates</p>
        </div>
        
        <div class="col-md-3 text-center">
            <h2 class="text-success display-6">
                {{ \App\Models\Teacher::count() }}
            </h2>
            <p class="text-muted">Teachers</p>
        </div>
        
        <div class="col-md-3 text-center">
            <h2 class="text-info display-6">
                {{ \App\Models\Response::whereNotNull('submitted_at')->count() }}
            </h2>
            <p class="text-muted">Responses</p>
        </div>
        
        <div class="col-md-3 text-center">
            <h2 class="text-warning display-6">
                {{ \App\Models\Question::count() }}
            </h2>
            <p class="text-muted">Questions</p>
        </div>
    </div>
    
    <!-- Call to Action -->
    <div class="row py-5 text-center">
        <div class="col-12">
            <h3>Ready to start collecting feedback?</h3>
            <p class="lead mb-4">
                Create your first survey template and start gathering valuable insights today.
            </p>
            <a href="{{ route('survey-templates.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus-circle me-2"></i> Create Your First Survey
            </a>
        </div>
    </div>
</div>
@endsection