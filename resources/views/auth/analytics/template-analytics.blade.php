@extends('layouts.app')

@section('title', 'Template Analytics: ' . $surveyTemplate->title)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>{{ $surveyTemplate->title }}</h1>
            @if($surveyTemplate->description)
            <p class="text-muted">{{ $surveyTemplate->description }}</p>
            @endif
        </div>
        <div>
            <a href="{{ route('survey-templates.edit', $surveyTemplate) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit"></i> Edit Template
            </a>
            <a href="{{ route('responses.by-template', $surveyTemplate) }}" class="btn btn-outline-success">
                <i class="fas fa-list"></i> View Responses
            </a>
        </div>
    </div>
    
    <!-- Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="text-primary">{{ $responseCount }}</h2>
                    <p class="mb-0">Total Responses</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="text-success">{{ $teachers->count() }}</h2>
                    <p class="mb-0">Assigned Teachers</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="text-info">{{ $surveyTemplate->sections->count() }}</h2>
                    <p class="mb-0">Sections</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="text-warning">{{ $surveyTemplate->questions->count() }}</h2>
                    <p class="mb-0">Questions</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Questions Analysis -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Questions Analysis</h5>
        </div>
        <div class="card-body">
            <div class="accordion" id="questionsAccordion">
                @foreach($surveyTemplate->sections as $section)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $section->id }}">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                data-bs-target="#collapse{{ $section->id }}">
                            <strong>{{ $section->title }}</strong>
                            <span class="badge bg-primary ms-2">{{ $section->questions->count() }} questions</span>
                        </button>
                    </h2>
                    <div id="collapse{{ $section->id }}" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            @foreach($section->questions as $question)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-0">{{ $question->text }}</h6>
                                            <div class="text-muted small">
                                                <span class="badge bg-info">{{ ucfirst($question->type) }}</span>
                                                @if($question->is_required)
                                                <span class="badge bg-warning">Required</span>
                                                @endif
                                                <span class="ms-2">{{ $question->answers_count }} responses</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.question-analytics', $question) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-chart-bar"></i> Detailed Analytics
                                        </a>
                                    </div>
                                    
                                    <!-- Quick Stats -->
                                    @if($question->type === 'multiple_choice' || $question->type === 'radio')
                                    <div class="mt-3">
                                        <p class="small text-muted mb-2">Top Choices:</p>
                                        @php
                                            $topOptions = $question->options->sortByDesc(function($option) {
                                                return $option->answers->count();
                                            })->take(3);
                                        @endphp
                                        @foreach($topOptions as $option)
                                        <div class="progress mb-2" style="height: 20px;">
                                            @php
                                                $percentage = $question->answers_count > 0 
                                                    ? ($option->answers->count() / $question->answers_count * 100) 
                                                    : 0;
                                            @endphp
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $percentage }}%">
                                                {{ $option->text }} ({{ round($percentage, 1) }}%)
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Assigned Teachers -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Assigned Teachers & Response Rates</h5>
        </div>
        <div class="card-body">
            @if($teachers->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Teacher</th>
                            <th>Department</th>
                            <th>Email</th>
                            <th>Survey Link</th>
                            <th>Responses</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        @php
                            $teacherResponseCount = $teacher->responses()
                                ->where('survey_template_id', $surveyTemplate->id)
                                ->whereNotNull('submitted_at')
                                ->count();
                        @endphp
                        <tr>
                            <td>{{ $teacher->name }}</td>
                            <td>{{ $teacher->department ?? 'N/A' }}</td>
                            <td>{{ $teacher->email }}</td>
                            <td>
                                <a href="{{ route('survey.link', ['teacher' => $teacher->id, 'template' => $surveyTemplate->id]) }}" 
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-external-link-alt"></i> Survey Link
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-{{ $teacherResponseCount > 0 ? 'success' : 'secondary' }}">
                                    {{ $teacherResponseCount }} responses
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.teacher-analytics', $teacher) }}" 
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-chart-pie"></i> Analytics
                                </a>
                                <a href="{{ route('responses.by-teacher', $teacher) }}" 
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-list"></i> Responses
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                <p class="text-muted">No teachers assigned to this template yet.</p>
                <a href="{{ route('survey-templates.edit', $surveyTemplate) }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Assign Teachers
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection