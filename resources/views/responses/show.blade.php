@extends('layouts.auth')

@section('title', 'Response #' . $response->id)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Response #{{ $response->id }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('responses.index') }}">Responses</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Response #{{ $response->id }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="btn-group">
            <a href="{{ route('responses.by-teacher', $response->teacher) }}" 
               class="btn btn-outline-primary">
                <i class="fas fa-chalkboard-teacher"></i> All Responses for {{ $response->teacher->name }}
            </a>
            <a href="javascript:window.print()" class="btn btn-outline-secondary">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
    </div>
    
    <!-- Response Header -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Response Details</h5>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Response ID:</th>
                            <td>#{{ $response->id }}</td>
                        </tr>
                        <tr>
                            <th>Submitted:</th>
                            <td>
                                {{ $response->submitted_at->format('F j, Y, g:i a') }}
                                <br>
                                <small class="text-muted">
                                    ({{ $response->submitted_at->diffForHumans() }})
                                </small>
                            </td>
                        </tr>
                        <tr>
                            <th>Duration:</th>
                            <td>
                                @php
                                    $duration = $response->submitted_at->diff($response->created_at);
                                @endphp
                                {{ $duration->format('%H:%I:%S') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Respondent & Target</h5>
                    <table class="table table-sm">
                        <tr>
                            <th width="40%">Teacher:</th>
                            <td>
                                <a href="{{ route('teacher-analytics', $response->teacher) }}">
                                    {{ $response->teacher->name }}
                                </a>
                                @if($response->teacher->department)
                                <br><small class="text-muted">{{ $response->teacher->department }}</small>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Survey Template:</th>
                            <td>
                                <a href="{{ route('template-analytics', $response->surveyTemplate) }}">
                                    {{ $response->surveyTemplate->title }}
                                </a>
                            </td>
                        </tr>
                        @if($response->respondent_name)
                        <tr>
                            <th>Respondent Name:</th>
                            <td>{{ $response->respondent_name }}</td>
                        </tr>
                        @endif
                        @if($response->respondent_email)
                        <tr>
                            <th>Respondent Email:</th>
                            <td>{{ $response->respondent_email }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Survey Responses -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Survey Answers</h5>
        </div>
        <div class="card-body">
            @php
                $answersByQuestion = $response->answers->groupBy('question_id');
                $template = $response->surveyTemplate;
            @endphp
            
            @foreach($template->sections as $section)
            <div class="section-response mb-5">
                <h4 class="border-bottom pb-2 mb-4">
                    <i class="fas fa-layer-group text-primary me-2"></i>
                    {{ $section->title }}
                </h4>
                
                @foreach($section->questions as $question)
                <div class="question-response mb-4">
                    <h6 class="mb-2">
                        {{ $question->text }}
                        @if($question->is_required)
                        <span class="badge bg-warning ms-2">Required</span>
                        @endif
                    </h6>
                    
                    @php
                        $questionAnswers = $answersByQuestion[$question->id] ?? collect();
                    @endphp
                    
                    @if($questionAnswers->isEmpty())
                    <div class="alert alert-warning py-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        No answer provided
                    </div>
                    @else
                    <div class="answer-container ps-4">
                        @if($question->type === 'short_answer' || $question->type === 'explanation')
                            @foreach($questionAnswers as $answer)
                            <div class="card mb-2">
                                <div class="card-body bg-light">
                                    <p class="mb-0">{{ $answer->answer_text }}</p>
                                </div>
                            </div>
                            @endforeach
                        @elseif($question->type === 'radio')
                            @foreach($questionAnswers as $answer)
                            <div class="card mb-2">
                                <div class="card-body bg-light">
                                    @if($answer->is_other)
                                    <div>
                                        <strong>Other:</strong>
                                        <p class="mb-0 mt-1">{{ $answer->other_text }}</p>
                                    </div>
                                    @elseif($answer->option)
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-circle text-primary me-2"></i>
                                        <span>{{ $answer->option->text }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @elseif($question->type === 'multiple_choice')
                            <div class="card">
                                <div class="card-body bg-light">
                                    <ul class="mb-0">
                                        @foreach($questionAnswers as $answer)
                                        <li class="mb-1">
                                            @if($answer->is_other)
                                            <strong>Other:</strong> {{ $answer->other_text }}
                                            @elseif($answer->option)
                                            <i class="fas fa-check text-success me-2"></i>
                                            {{ $answer->option->text }}
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between">
                <div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ $answersByQuestion->flatten()->count() }} questions answered
                    </small>
                </div>
                <div class="btn-group">
                    @if($response->id > 1)
                    <a href="{{ route('responses.show', $response->id - 1) }}" 
                       class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Previous Response
                    </a>
                    @endif
                    @if(\App\Models\Response::where('id', '>', $response->id)->exists())
                    <a href="{{ route('responses.show', $response->id + 1) }}" 
                       class="btn btn-outline-secondary">
                        Next Response <i class="fas fa-arrow-right"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection