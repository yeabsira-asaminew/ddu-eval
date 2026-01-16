@extends('layouts.auth')

@section('title', 'Survey Responses')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Survey Responses</h1>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download"></i> Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">CSV Format</a></li>
                <li><a class="dropdown-item" href="#">Excel Format</a></li>
                <li><a class="dropdown-item" href="#">PDF Report</a></li>
            </ul>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('responses.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="teacher_id" class="form-label">Filter by Teacher</label>
                        <select name="teacher_id" id="teacher_id" class="form-select">
                            <option value="">All Teachers</option>
                            @foreach(\App\Models\Teacher::all() as $teacher)
                            <option value="{{ $teacher->id }}" 
                                {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="template_id" class="form-label">Filter by Template</label>
                        <select name="template_id" id="template_id" class="form-select">
                            <option value="">All Templates</option>
                            @foreach(\App\Models\SurveyTemplate::all() as $template)
                            <option value="{{ $template->id }}" 
                                {{ request('template_id') == $template->id ? 'selected' : '' }}>
                                {{ $template->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" name="date_from" id="date_from" 
                               class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" name="date_to" id="date_to" 
                               class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Apply Filters
                            </button>
                            <a href="{{ route('responses.index') }}" class="btn btn-outline-secondary">
                                Clear Filters
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Responses Table -->
    <div class="card">
        <div class="card-body">
            @if($responses->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Response ID</th>
                            <th>Teacher</th>
                            <th>Survey Template</th>
                            <th>Respondent</th>
                            <th>Submitted At</th>
                            <th>Questions Answered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responses as $response)
                        <tr>
                            <td>#{{ $response->id }}</td>
                            <td>
                                <a href="{{ route('responses.by-teacher', $response->teacher) }}">
                                    {{ $response->teacher->name }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('responses.by-template', $response->surveyTemplate) }}">
                                    {{ $response->surveyTemplate->title }}
                                </a>
                            </td>
                            <td>
                                @if($response->respondent_name)
                                <div>
                                    <strong>{{ $response->respondent_name }}</strong>
                                    @if($response->respondent_email)
                                    <br><small class="text-muted">{{ $response->respondent_email }}</small>
                                    @endif
                                </div>
                                @else
                                <span class="text-muted">Anonymous</span>
                                @endif
                            </td>
                            <td>
                                {{ $response->submitted_at->format('M d, Y H:i') }}
                                <br>
                                <small class="text-muted">
                                    {{ $response->submitted_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $response->answers_count ?? 0 }} answers
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('responses.show', $response) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this response?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $responses->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h4>No survey responses yet</h4>
                <p class="text-muted">
                    @if(request()->hasAny(['teacher_id', 'template_id', 'date_from', 'date_to']))
                    No responses match your filter criteria. Try adjusting your filters.
                    @else
                    Once teachers receive responses to their surveys, they will appear here.
                    @endif
                </p>
                @if(!request()->hasAny(['teacher_id', 'template_id', 'date_from', 'date_to']))
                <a href="{{ route('survey-templates.index') }}" class="btn btn-primary">
                    <i class="fas fa-clipboard-list"></i> View Survey Templates
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection