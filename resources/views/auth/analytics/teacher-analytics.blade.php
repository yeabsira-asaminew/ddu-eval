@extends('layouts.app')

@section('title', 'Analytics: ' . $teacher->name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>{{ $teacher->name }}</h1>
            @if($teacher->department)
            <p class="text-muted">{{ $teacher->department }}</p>
            @endif
        </div>
        <div class="btn-group">
            <a href="{{ route('responses.by-teacher', $teacher) }}" class="btn btn-outline-success">
                <i class="fas fa-list"></i> View Responses
            </a>
            <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit"></i> Edit Teacher
            </a>
        </div>
    </div>
    
    <!-- Overview Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Responses</h6>
                            @php
                                $totalResponses = $teacher->responses()
                                    ->whereNotNull('submitted_at')
                                    ->count();
                            @endphp
                            <h2 class="mb-0">{{ $totalResponses }}</h2>
                        </div>
                        <i class="fas fa-list-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Active Surveys</h6>
                            @php
                                $activeSurveys = $teacher->surveyTemplates()
                                    ->where('is_active', true)
                                    ->count();
                            @endphp
                            <h2 class="mb-0">{{ $activeSurveys }}</h2>
                        </div>
                        <i class="fas fa-clipboard-list fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Avg. Responses/Month</h6>
                            @php
                                $firstResponse = $teacher->responses()
                                    ->whereNotNull('submitted_at')
                                    ->oldest('submitted_at')
                                    ->first();
                                
                                if ($firstResponse && $totalResponses > 0) {
                                    $monthsDiff = $firstResponse->submitted_at->diffInMonths(now());
                                    $avgPerMonth = $monthsDiff > 0 ? round($totalResponses / $monthsDiff, 1) : $totalResponses;
                                } else {
                                    $avgPerMonth = 0;
                                }
                            @endphp
                            <h2 class="mb-0">{{ $avgPerMonth }}</h2>
                        </div>
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Response Rate</h6>
                            @php
                                $assignedCount = $teacher->surveyTemplates()->count();
                                $uniqueSurveys = $teacher->responses()
                                    ->whereNotNull('submitted_at')
                                    ->distinct('survey_template_id')
                                    ->count('survey_template_id');
                                
                                $responseRate = $assignedCount > 0 
                                    ? round(($uniqueSurveys / $assignedCount) * 100, 1) 
                                    : 0;
                            @endphp
                            <h2 class="mb-0">{{ $responseRate }}%</h2>
                        </div>
                        <i class="fas fa-percentage fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Survey Response Statistics -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Survey Response Statistics</h5>
        </div>
        <div class="card-body">
            @if($responseStats->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Survey Template</th>
                            <th>Total Responses</th>
                            <th>First Response</th>
                            <th>Last Response</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responseStats as $stat)
                        <tr>
                            <td>
                                <strong>{{ $stat->title }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $stat->response_count }}</span>
                            </td>
                            <td>
                                @if($stat->first_response)
                                {{ \Carbon\Carbon::parse($stat->first_response)->format('M d, Y') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($stat->last_response)
                                {{ \Carbon\Carbon::parse($stat->last_response)->format('M d, Y') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('responses.by-template', \App\Models\SurveyTemplate::where('title', $stat->title)->first()) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View Responses
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                <h5>No response data available</h5>
                <p class="text-muted">This teacher hasn't received any survey responses yet.</p>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Response Trend Chart -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Response Trend (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="responseTrendChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @foreach($teacher->surveyTemplates->where('is_active', true) as $template)
                        <a href="{{ route('survey.link', ['teacher' => $teacher->id, 'template' => $template->id]) }}" 
                           target="_blank" class="btn btn-outline-primary text-start">
                            <i class="fas fa-external-link-alt me-2"></i>
                            {{ $template->title }} Survey
                        </a>
                        @endforeach
                        
                        <a href="{{ route('survey-templates.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus-circle me-2"></i>
                            Assign More Surveys
                        </a>
                        
                        <a href="{{ route('responses.index') }}?teacher_id={{ $teacher->id }}" 
                           class="btn btn-outline-info">
                            <i class="fas fa-filter me-2"></i>
                            Filter All Responses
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
    // Prepare data for trend chart
    const ctx = document.getElementById('responseTrendChart').getContext('2d');
    
    // Generate last 6 months labels
    const months = [];
    for (let i = 5; i >= 0; i--) {
        const date = new Date();
        date.setMonth(date.getMonth() - i);
        months.push(date.toLocaleString('default', { month: 'short' }));
    }
    
    // Mock data - in real app, fetch this from API
    const responseData = [12, 19, 8, 15, 10, 14];
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Responses',
                data: responseData,
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Responses'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month'
                    }
                }
            }
        }
    });
});
</script>
@endpush