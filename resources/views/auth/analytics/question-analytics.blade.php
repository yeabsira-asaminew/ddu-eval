@extends('layouts.app')

@section('title', 'Question Analytics')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Question Analytics</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('survey-templates.index') }}">Templates</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.template-analytics', $question->section->surveyTemplate) }}">
                            {{ $question->section->surveyTemplate->title }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Question {{ $question->order + 1 }}
                    </li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('survey-templates.edit', $question->section->surveyTemplate) }}" 
               class="btn btn-outline-primary">
                <i class="fas fa-edit"></i> Edit Template
            </a>
        </div>
    </div>
    
    <!-- Question Header -->
    <div class="card mb-4">
        <div class="card-body">
            <h4>{{ $question->text }}</h4>
            <div class="text-muted">
                <span class="badge bg-info">{{ ucfirst($question->type) }}</span>
                @if($question->is_required)
                <span class="badge bg-warning">Required</span>
                @endif
                @if($question->has_other_option)
                <span class="badge bg-secondary">Has "Other" Option</span>
                @endif
                <span class="ms-3">
                    <i class="fas fa-chart-bar"></i> {{ $totalResponses }} total responses
                </span>
            </div>
            <p class="mt-3 mb-0">
                <strong>Section:</strong> {{ $question->section->title }}<br>
                <strong>Template:</strong> {{ $question->section->surveyTemplate->title }}
            </p>
        </div>
    </div>
    
    <div class="row">
        <!-- Left Column: Charts & Statistics -->
        <div class="col-md-8">
            @if(in_array($question->type, ['multiple_choice', 'radio']))
            <!-- Options Chart -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Response Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="optionsChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <!-- Options Table -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Detailed Breakdown</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Option</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                    <th>Bar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($optionStats as $optionText => $stats)
                                <tr>
                                    <td>{{ $optionText }}</td>
                                    <td>{{ $stats['count'] }}</td>
                                    <td>{{ $stats['percentage'] }}%</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $stats['percentage'] }}%">
                                                {{ $stats['percentage'] }}%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Text Responses -->
            @if(in_array($question->type, ['short_answer', 'explanation']) && $textResponses->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Text Responses</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($textResponses as $answer)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>
                                    @if($answer->response->respondent_name)
                                    {{ $answer->response->respondent_name }}
                                    @else
                                    Anonymous
                                    @endif
                                </strong>
                                <small class="text-muted">
                                    {{ $answer->response->teacher->name }} - 
                                    {{ $answer->created_at->format('M d, Y H:i') }}
                                </small>
                            </div>
                            <p class="mb-0">{{ $answer->answer_text }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Right Column: Summary & Actions -->
        <div class="col-md-4">
            <!-- Summary Stats -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Summary Statistics</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Responses
                            <span class="badge bg-primary rounded-pill">{{ $totalResponses }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Question Type
                            <span class="badge bg-info">{{ ucfirst($question->type) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Required
                            <span class="badge bg-{{ $question->is_required ? 'warning' : 'secondary' }}">
                                {{ $question->is_required ? 'Yes' : 'No' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Has "Other" Option
                            <span class="badge bg-{{ $question->has_other_option ? 'secondary' : 'secondary' }}">
                                {{ $question->has_other_option ? 'Yes' : 'No' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- "Other" Responses -->
            @if($question->has_other_option && $otherTextResponses->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">"Other" Responses</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($otherTextResponses as $answer)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between mb-1">
                                <small>
                                    @if($answer->response->respondent_name)
                                    {{ $answer->response->respondent_name }}
                                    @else
                                    Anonymous
                                    @endif
                                </small>
                                <small class="text-muted">
                                    {{ $answer->created_at->format('M d, Y') }}
                                </small>
                            </div>
                            <p class="mb-0 small">{{ $answer->other_text }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('survey-templates.edit', $question->section->surveyTemplate) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit This Question
                        </a>
                        <a href="{{ route('admin.template-analytics', $question->section->surveyTemplate) }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-arrow-left"></i> Back to Template
                        </a>
                        <a href="{{ route('responses.by-template', $question->section->surveyTemplate) }}" 
                           class="btn btn-outline-success">
                            <i class="fas fa-list"></i> View All Responses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    @if(in_array($question->type, ['multiple_choice', 'radio']))
    // Prepare data for chart
    const labels = @json(array_keys($optionStats));
    const data = @json(array_column($optionStats, 'count'));
    const backgroundColors = [
        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
        '#9966FF', '#FF9F40', '#8AC926', '#1982C4'
    ];
    
    // Create chart
    const ctx = document.getElementById('optionsChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors.slice(0, labels.length),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    @endif
});
</script>
@endpush