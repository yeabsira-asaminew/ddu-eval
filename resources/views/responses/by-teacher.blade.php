@extends('layouts.auth')

@section('title', 'Responses for ' . $teacher->name)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Responses for {{ $teacher->name }}</h1>
            @if($teacher->department)
            <p class="text-muted mb-0">{{ $teacher->department }}</p>
            @endif
        </div>
        <div>
            <a href="{{ route('teacher-analytics', $teacher) }}" class="btn btn-outline-info">
                <i class="fas fa-chart-pie"></i> Analytics
            </a>
            <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit"></i> Edit Teacher
            </a>
        </div>
    </div>
    
    <!-- Teacher Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="text-primary">{{ $responses->total() }}</h2>
                    <p class="mb-0">Total Responses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    @php
                        $uniqueTemplates = \App\Models\Response::where('teacher_id', $teacher->id)
                            ->distinct('survey_template_id')
                            ->count('survey_template_id');
                    @endphp
                    <h2 class="text-success">{{ $uniqueTemplates }}</h2>
                    <p class="mb-0">Different Surveys</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    @php
                        $lastResponse = \App\Models\Response::where('teacher_id', $teacher->id)
                            ->whereNotNull('submitted_at')
                            ->latest('submitted_at')
                            ->first();
                    @endphp
                    <h6 class="text-info">
                        @if($lastResponse)
                        {{ $lastResponse->submitted_at->format('M d, Y') }}
                        @else
                        No responses
                        @endif
                    </h6>
                    <p class="mb-0">Last Response</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    @php
                        $assignedCount = $teacher->surveyTemplates()->count();
                    @endphp
                    <h2 class="text-warning">{{ $assignedCount }}</h2>
                    <p class="mb-0">Assigned Surveys</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Responses List -->
    <div class="card">
        <div class="card-body">
            @if($responses->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Response ID</th>
                            <th>Survey Template</th>
                            <th>Respondent</th>
                            <th>Submitted At</th>
                            <th>Questions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responses as $response)
                        <tr>
                            <td>#{{ $response->id }}</td>
                            <td>
                                <a href="{{ route('admin.template-analytics', $response->surveyTemplate) }}">
                                    {{ $response->surveyTemplate->title }}
                                </a>
                                @if(!$response->surveyTemplate->is_active)
                                <span class="badge bg-secondary ms-1">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($response->respondent_name)
                                {{ $response->respondent_name }}
                                @if($response->respondent_email)
                                <br><small class="text-muted">{{ $response->respondent_email }}</small>
                                @endif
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
                <h4>No responses yet for {{ $teacher->name }}</h4>
                <p class="text-muted">Once students submit feedback for this teacher, responses will appear here.</p>
                
                @if($teacher->surveyTemplates->isNotEmpty())
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5>Active Survey Links:</h5>
                                <div class="list-group">
                                    @foreach($teacher->surveyTemplates->where('is_active', true) as $template)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>{{ $template->title }}</div>
                                        <a href="{{ route('survey.link', ['teacher' => $teacher->id, 'template' => $template->id]) }}" 
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt"></i> Survey Link
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <a href="{{ route('survey-templates.index') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-clipboard-list"></i> Assign Surveys to This Teacher
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection