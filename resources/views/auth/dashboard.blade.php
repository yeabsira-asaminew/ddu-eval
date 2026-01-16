@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Survey System Dashboard</h1>
        <a href="{{ route('survey-templates.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Create Template
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Total Templates -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Templates</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalTemplates }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('survey-templates.index') }}" class="small text-primary">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Teachers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalTeachers }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('teachers.index') }}" class="small text-success">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Responses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Responses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalResponses }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('responses.index') }}" class="small text-info">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Active Surveys -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Active Surveys</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $activeTemplates }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('template-analytics', \App\Models\SurveyTemplate::where('is_active', true)->first() ?? 1) }}" class="small text-warning">
                        View Analytics <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Recent Responses (Area Chart) -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <!-- Card Header -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Survey Responses</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    @if($recentResponses->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Response ID</th>
                                    <th>Teacher</th>
                                    <th>Survey</th>
                                    <th>Respondent</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentResponses as $response)
                                <tr>
                                    <td>#{{ $response->id }}</td>
                                    <td>{{ $response->teacher->name }}</td>
                                    <td>{{ $response->surveyTemplate->title }}</td>
                                    <td>
                                        @if($response->respondent_name)
                                        <div class="small">
                                            {{ $response->respondent_name }}
                                            @if($response->respondent_email)
                                            <br><span class="text-muted">{{ $response->respondent_email }}</span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="text-muted small">Anonymous</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            {{ $response->submitted_at->format('M d, Y') }}
                                            <br><span class="text-muted">{{ $response->submitted_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('responses.show', $response) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye fa-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                        <p class="text-muted">No survey responses yet.</p>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('responses.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-list"></i> View All Responses
                    </a>
                </div>
            </div>
        </div>

        <!-- System Overview (Pie Chart) -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <!-- Card Header -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">System Overview</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="systemOverviewChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-primary"></i> Active Templates
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Teachers with Surveys
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-info"></i> Today's Responses
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Quick Actions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('survey-templates.create') }}" 
                               class="btn btn-outline-primary btn-block">
                                <i class="fas fa-plus fa-sm"></i> Create New Template
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('teachers.create') }}" 
                               class="btn btn-outline-success btn-block">
                                <i class="fas fa-user-plus fa-sm"></i> Add New Teacher
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('survey-templates.index') }}" 
                               class="btn btn-outline-info btn-block">
                                <i class="fas fa-clipboard-list fa-sm"></i> Manage Templates
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('teachers.index') }}" 
                               class="btn btn-outline-warning btn-block">
                                <i class="fas fa-chalkboard-teacher fa-sm"></i> Manage Teachers
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Survey Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Survey Status</h6>
                </div>
                <div class="card-body">
                    <h4 class="small font-weight-bold">Template Creation <span class="float-right">
                        @php
                            $templateProgress = $totalTemplates > 0 ? 100 : 0;
                        @endphp
                        {{ $templateProgress }}%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-primary" role="progressbar" 
                             style="width: {{ $templateProgress }}%" 
                             aria-valuenow="{{ $templateProgress }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"></div>
                    </div>
                    
                    <h4 class="small font-weight-bold">Teacher Assignment <span class="float-right">
                        {{ $teacherAssignment }}%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $teacherAssignment }}%" 
                             aria-valuenow="{{ $teacherAssignment }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"></div>
                    </div>
                    
                    <h4 class="small font-weight-bold">Response Rate <span class="float-right">
                        {{ $responseRate }}%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-info" role="progressbar" 
                             style="width: {{ $responseRate }}%" 
                             aria-valuenow="{{ $responseRate }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"></div>
                    </div>
                    
                    <h4 class="small font-weight-bold">System Utilization <span class="float-right">
                        {{ $utilization }}%</span></h4>
                    <div class="progress">
                        <div class="progress-bar bg-warning" role="progressbar" 
                             style="width: {{ $utilization }}%" 
                             aria-valuenow="{{ $utilization }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="col-lg-6 mb-4">
            <!-- System Stats -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">System Statistics</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Active Survey Templates
                            <span class="badge badge-primary badge-pill">
                                {{ $activeTemplates }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Teachers with Surveys
                            <span class="badge badge-success badge-pill">
                                {{ $teachersWithSurveys }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Today's Responses
                            <span class="badge badge-info badge-pill">
                                {{ $todaysResponses }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Questions
                            <span class="badge badge-warning badge-pill">
                                {{ $totalQuestions }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Sections
                            <span class="badge badge-secondary badge-pill">
                                {{ $totalSections }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Average Response Time
                            <span class="badge badge-dark badge-pill">
                                {{ round($avgResponseTime) }} min
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
                </div>
                <div class="card-body">
                    @if($recentResponses->isNotEmpty())
                    <div class="list-group list-group-flush">
                        @foreach($recentResponses->take(5) as $response)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $response->teacher->name }}</h6>
                                <small>{{ $response->submitted_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 small">
                                Completed: {{ $response->surveyTemplate->title }}
                                @if($response->respondent_name)
                                <br><span class="text-muted">By: {{ $response->respondent_name }}</span>
                                @endif
                            </p>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-clock fa-2x text-gray-300 mb-2"></i>
                        <p class="text-muted small">No recent activity</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Page level plugins -->
<script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>

<script>
// System Overview Chart
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById("systemOverviewChart").getContext('2d');
    
    var activeTemplates = {{ $activeTemplates }};
    var teachersWithSurveys = {{ $teachersWithSurveys }};
    var todaysResponses = {{ $todaysResponses }};
    
    var systemOverviewChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active Templates', 'Teachers with Surveys', "Today's Responses"],
            datasets: [{
                data: [activeTemplates, teachersWithSurveys, todaysResponses],
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                hoverBorderColor: "rgba(234, 236, 244, 1)"
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, data) {
                        var label = data.labels[tooltipItem.index] || '';
                        var value = data.datasets[0].data[tooltipItem.index];
                        return label + ': ' + value;
                    }
                }
            },
            legend: {
                display: false
            },
            cutoutPercentage: 70,
        },
    });
});
</script>
@endpush