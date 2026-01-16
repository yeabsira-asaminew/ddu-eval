@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Employee's Detail</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Tabs -->
        <ul class="nav nav-tabs shadow-sm" id="employeeTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="personal-tab" data-toggle="tab" href="#personal" role="tab">
                    <i class="fas fa-user"></i> Personal Info
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="other-tab" data-toggle="tab" href="#other" role="tab">
                    <i class="fas fa-info-circle"></i> Other Info
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="attendance-tab" data-toggle="tab" href="#attendance" role="tab">
                    <i class="fas fa-chart-bar"></i> Attendance Analytics
                </a>
            </li>
            @if ($isHR)
                <li class="nav-item">
                    <a class="nav-link" id="feedback-tab" data-toggle="tab" href="#feedback" role="tab">
                        <i class="fas fa-comments"></i> Feedback Analysis
                    </a>
                </li>
            @endif
        </ul>

        <div class="tab-content mt-4" id="employeeTabContent">

            <!-- Personal Info -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                <div class="card shadow-sm border-left-primary mb-4">
                    <div class="card-body">
                        <h5 class="font-weight-bold text-primary mb-3">Personal Information</h5>
                        <hr>
                        <div class="row">
                            <!-- Employee Photo -->
                            <div class="col-md-3 text-center">
                                @if ($employee->photo)
                                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="Employee Photo"
                                        class="img-fluid rounded-circle shadow-sm mb-3"
                                        style="max-width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/img/default-avatar.png') }}" alt="Default Avatar"
                                        class="img-fluid rounded-circle shadow-sm mb-3"
                                        style="max-width: 150px; height: 150px; object-fit: cover;">
                                @endif
                            </div>

                            <!-- Employee Info -->
                            <div class="col-md-9">
                                <p><strong>Name:</strong> {{ $employee->first_name }} {{ $employee->middle_name ?? '' }}
                                    {{ $employee->last_name }}</p>
                                <p><strong>Gender:</strong> {{ $employee->gender }}</p>
                                <p><strong>Email:</strong> {{ $employee->email }}</p>
                                <p><strong>Phone:</strong> {{ $employee->phone_number }}</p>
                                <p><strong>Birth Date:</strong> {{ $employee->date_of_birth }}</p>

                                <hr>

                                <!-- Employee QR -->
                                <div class="d-flex align-items-center">
                                    @if ($employee->qr_code)
                                        <div class="me-3">
                                            <img src="{{ asset($employee->qr_code) }}" alt="Employee QR Code"
                                                class="img-thumbnail shadow-sm" style="max-width: 120px;">

                                        </div>
                                        <span class="badge bg-success">QR Code Generated</span>
                                    @else
                                        <form action="{{ route('employees.generateQr', $employee->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary shadow-sm">
                                                <i class="fas fa-qrcode"></i> Generate QR Code
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Other Info -->
            <div class="tab-pane fade" id="other" role="tabpanel">
                <div class="card shadow-sm border-left-success mb-4">
                    <div class="card-body">
                        <h5 class="font-weight-bold text-success">Other Information</h5>
                        <hr>
                        <p><strong>Employee Code:</strong> {{ $employee->employee_code }}</p>
                        <p><strong>Department:</strong> {{ $employee->department->name ?? 'N/A' }}</p>
                        <p><strong>Position:</strong> {{ $employee->position ?? 'N/A' }}</p>
                        <p><strong>Status:</strong>
                            <span class="badge {{ $employee->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </p>
                        <p><strong>On Leave:</strong>
                            <span class="badge {{ $employee->on_leave ? 'bg-warning' : 'bg-info' }}">
                                {{ $employee->on_leave ? 'Yes' : 'No' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Attendance Analytics -->
            <div class="tab-pane fade" id="attendance" role="tabpanel">
                <div class="card shadow-sm border-left-info">
                    <div class="card-body">
                        <h5 class="font-weight-bold text-info mb-3">Attendance Analytics</h5>

                        <!-- Toggle Buttons -->
                        <div class="btn-group mb-3" role="group">
                            <button type="button" class="btn btn-outline-primary active" id="btnThisMonth">
                                <i class="fas fa-calendar-alt"></i> This Month
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnSelectMonth">
                                <i class="fas fa-search"></i> Select Month
                            </button>
                            <button type="button" class="btn btn-outline-dark" id="btnAllTime">
                                <i class="fas fa-infinity"></i> All Time
                            </button>
                            <button type="button" class="btn btn-outline-success" id="btnSelectDate">
                                <i class="fas fa-calendar-day"></i> Select Date
                            </button>
                        </div>

                        <!-- Select Month Form -->
                        <form id="monthFilterForm" class="form-inline mb-3 d-none">
                            <label class="mr-2">Month</label>
                            <select name="month" id="month" class="form-control mr-2">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == date('m') ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endfor
                            </select>
                            <label class="mr-2">Year</label>
                            <select name="year" id="year" class="form-control mr-2">
                                @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                        </form>

                        <!-- Select Date Form -->
                        <form id="dateFilterForm" class="form-inline mb-3 d-none">
                            <label class="mr-2">Date</label>
                            <input type="date" name="date" id="date" class="form-control mr-2"
                                value="{{ date('Y-m-d') }}">
                            <button type="submit" class="btn btn-sm btn-success">Apply</button>
                        </form>

                        <!-- Two Charts -->
                        <div class="row">
                            <div class="col-md-6">
                                <canvas id="attendanceChartMorning" height="100"></canvas>
                            </div>
                            <div class="col-md-6">
                                <canvas id="attendanceChartAfternoon" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($isHR)
                <!-- Feedback Analysis -->
                <div class="tab-pane fade" id="feedback" role="tabpanel">
                    <div class="card shadow-sm border-left-warning">
                        <div class="card-body">
                            <h5 class="font-weight-bold text-warning mb-3">Feedback Analysis for
                                {{ $employee->first_name }} {{ $employee->middle_name ?? '' }} {{ $employee->last_name }}
                            </h5>

                            <!-- Average Rating Display + Filter + Report Form -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Average Feedback Rating</h6>
                                            <div class="display-4 font-weight-bold text-primary">
                                                {{ number_format($averageRating, 1) }}/5
                                            </div>
                                            <div class="mt-2">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= floor($averageRating))
                                                        <i class="fas fa-star text-warning"></i>
                                                    @elseif($i - 0.5 <= $averageRating)
                                                        <i class="fas fa-star-half-alt text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-warning"></i>
                                                    @endif
                                                @endfor
                                                <span class="ml-2 text-muted">({{ $totalFeedbacks }} reviews)</span>
                                            </div>
                                            @if($totalFeedbacks > 0)
                                                <div class="mt-3">
                                                    <small class="text-muted">
                                                        Min: {{ $minRating }}/5 | Max: {{ $maxRating }}/5
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Date Filter -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Filter by Date Range</h6>

                                            <!-- Filter form: reloads page with query params and anchors to #feedback -->
                                            <form id="feedbackFilterForm" class="form-inline">
                                                <div class="form-group mr-2 mb-2">
                                                    <select name="filter_type" id="filter_type" class="form-control">
                                                        <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>All Time</option>
                                                        <option value="date" {{ $filterType == 'date' ? 'selected' : '' }}>Specific Date</option>
                                                        <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Month</option>
                                                        <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Year</option>
                                                        <option value="range" {{ $filterType == 'range' ? 'selected' : '' }}>Date Range</option>
                                                    </select>
                                                </div>

                                                <!-- Specific Date -->
                                                <div class="form-group mr-2 mb-2 {{ $filterType != 'date' ? 'd-none' : '' }}" id="filter_date_div">
                                                    <input type="date" name="filter_value" id="filter_date"
                                                        value="{{ $filterType == 'date' ? $filterValue : date('Y-m-d') }}"
                                                        class="form-control">
                                                </div>

                                                <!-- Month -->
                                                <div class="form-group mr-2 mb-2 {{ $filterType != 'month' ? 'd-none' : '' }}" id="filter_month_div">
                                                    <select name="filter_value" id="filter_month" class="form-control">
                                                        @for ($m = 1; $m <= 12; $m++)
                                                            <option value="{{ $m }}"
                                                                {{ $filterType == 'month' && $filterValue == $m ? 'selected' : '' }}>
                                                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>

                                                <!-- Year -->
                                                <div class="form-group mr-2 mb-2 {{ !in_array($filterType, ['month', 'year']) ? 'd-none' : '' }}" id="filter_year_div">
                                                    <select name="filter_year" id="filter_year" class="form-control">
                                                        @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                                                            <option value="{{ $y }}"
                                                                {{ ($filterType == 'year' && $filterValue == $y) || ($filterType == 'month' && $filterYear == $y) ? 'selected' : '' }}>
                                                                {{ $y }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>

                                                <!-- Date Range -->
                                                <div class="form-group mr-2 mb-2 {{ $filterType != 'range' ? 'd-none' : '' }}" id="filter_range_div">
                                                    <div class="d-flex">
                                                        <input type="date" name="start_date" id="filter_start_date"
                                                            value="{{ $startDate ?? '' }}"
                                                            class="form-control mr-1" placeholder="Start Date">
                                                        <span class="align-self-center mx-1">to</span>
                                                        <input type="date" name="end_date" id="filter_end_date"
                                                            value="{{ $endDate ?? '' }}"
                                                            class="form-control ml-1" placeholder="End Date">
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-primary mb-2">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <button type="button" id="resetFilter" class="btn btn-secondary mb-2 ml-1">
                                                    <i class="fas fa-redo"></i> Reset
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Excel Report Generation Form -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="m-0 font-weight-bold">
                                                <i class="fas fa-file-excel"></i> Generate Excel Report
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <form id="excelReportForm" action="{{ route('feedback.generateemployeereport') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="employee_code" value="{{ $employee->employee_code }}">

                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="report_type" class="font-weight-bold">Report Type *</label>
                                                            <select class="form-control" id="report_type" name="report_type" required>
                                                                <option value="">Select Report Type</option>
                                                                <option value="daily" {{ old('report_type') == 'daily' ? 'selected' : '' }}>Specific Date</option>
                                                                <option value="monthly" {{ old('report_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                                <option value="yearly" {{ old('report_type') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                                                <option value="range" {{ old('report_type') == 'range' ? 'selected' : '' }}>Date Range</option>
                                                                <option value="all" {{ old('report_type') == 'all' ? 'selected' : '' }}>All Time</option>
                                                            </select>
                                                            @error('report_type')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group" id="excel_start_date_group">
                                                            <label for="excel_start_date" class="font-weight-bold">Start Date</label>
                                                            <input type="date" class="form-control" id="excel_start_date" name="start_date"
                                                                   value="{{ old('start_date', request()->get('start_date', $startDate ?? '')) }}">
                                                            @error('start_date')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <div class="form-group" id="excel_end_date_group" style="display: none;">
                                                            <label for="excel_end_date" class="font-weight-bold">End Date</label>
                                                            <input type="date" class="form-control" id="excel_end_date" name="end_date"
                                                                   value="{{ old('end_date', request()->get('end_date', $endDate ?? '')) }}">
                                                            @error('end_date')
                                                                <span class="text-danger">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fas fa-download"></i> Download Excel Report
                                                        </button>
                                                        <small class="text-muted ml-2">
                                                            Report includes: All feedback data, statistics, and rating distribution chart
                                                        </small>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating Distribution -->
                            @if($totalFeedbacks > 0)
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="m-0 font-weight-bold text-primary">Rating Distribution</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="chart-container" style="position: relative; height:300px;">
                                                            <canvas id="ratingPieChart"></canvas>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="rating-stats">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <div class="rating-color-indicator bg-danger mr-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                                                                <div>
                                                                    <strong>Low Ratings (≤ 2):</strong>
                                                                    <span class="badge badge-danger ml-2">{{ $lowRatingsCount }}</span>
                                                                    <small class="text-muted d-block">{{ $lowRatingsCount > 0 ? number_format(($lowRatingsCount/$totalFeedbacks)*100, 1) : 0 }}%</small>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-3">
                                                                <div class="rating-color-indicator bg-primary mr-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                                                                <div>
                                                                    <strong>Medium Ratings (3):</strong>
                                                                    <span class="badge badge-primary ml-2">{{ $mediumRatingsCount }}</span>
                                                                    <small class="text-muted d-block">{{ $mediumRatingsCount > 0 ? number_format(($mediumRatingsCount/$totalFeedbacks)*100, 1) : 0 }}%</small>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center mb-3">
                                                                <div class="rating-color-indicator bg-success mr-2" style="width: 20px; height: 20px; border-radius: 50%;"></div>
                                                                <div>
                                                                    <strong>High Ratings (≥ 4):</strong>
                                                                    <span class="badge badge-success ml-2">{{ $highRatingsCount }}</span>
                                                                    <small class="text-muted d-block">{{ $highRatingsCount > 0 ? number_format(($highRatingsCount/$totalFeedbacks)*100, 1) : 0 }}%</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Feedback Table -->
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold text-primary">Feedback Records</h6>
                                    <div>
                                        <span class="badge bg-info mr-2">Employee Code: {{ $employee->employee_code }}</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="feedbackTable" width="100%" cellspacing="0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Rating</th>
                                                    <th>Feedback Comments</th>
                                                    <th>Reviewer</th>
                                                    <th>Phone</th>
                                                    <th>Date & Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($feedbacks as $feedback)
                                                    <tr class="
                                                        @if($feedback->rate <= 2) table-danger
                                                        @elseif($feedback->rate >= 4) table-success
                                                        @else table-primary
                                                        @endif
                                                    ">
                                                        <td>{{ $loop->iteration + ($feedbacks->currentPage() - 1) * $feedbacks->perPage() }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <span class="mr-2">{{ $feedback->rate }}/5</span>
                                                                <div>
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= $feedback->rate)
                                                                            <i class="fas fa-star text-warning" style="font-size: 0.8rem;"></i>
                                                                        @else
                                                                            <i class="far fa-star text-warning" style="font-size: 0.8rem;"></i>
                                                                        @endif
                                                                    @endfor
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ $feedback->feedback ?? 'No comments' }}</td>
                                                        <td>{{ $feedback->reviewer ?? 'Anonymous' }}</td>
                                                        <td>{{ $feedback->phone ?? 'N/A' }}</td>
                                                        <td>{{ $feedback->created_at->format('M j, Y g:i A') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center">No feedback records found for the selected period.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    @if ($feedbacks->hasPages())
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="text-muted">
                                                Showing {{ $feedbacks->firstItem() }} to {{ $feedbacks->lastItem() }} of
                                                {{ $feedbacks->total() }} entries
                                            </div>
                                            <nav>
                                                {{ $feedbacks->appends(request()->except('page'))->links() }}
                                            </nav>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .pagination .page-link {
            color: #858796;
            border: 1px solid #dddfeb;
        }

        .pagination .page-item.active .page-link {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .star-rating {
            color: #ffc107;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #4e73df;
            font-weight: 600;
        }

        .border-left-primary {
            border-left: 4px solid #4e73df !important;
        }

        .border-left-success {
            border-left: 4px solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 4px solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 4px solid #f6c23e !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>

    <script>
        // ----------------------------
        // Attendance chart helper code
        // ----------------------------
        let ctxMorning = document.getElementById("attendanceChartMorning").getContext('2d');
        let ctxAfternoon = document.getElementById("attendanceChartAfternoon").getContext('2d');
        let chartMorning, chartAfternoon;

        function renderCharts(morning, afternoon, label = "This Month") {
            if (chartMorning) chartMorning.destroy();
            if (chartAfternoon) chartAfternoon.destroy();

            chartMorning = new Chart(ctxMorning, {
                type: 'bar',
                data: {
                    labels: ["Present", "Absent", "Late"],
                    datasets: [{
                        label: label + " (Morning)",
                        data: [morning.present, morning.absent, morning.late],
                        backgroundColor: ['#1cc88a', '#e74a3b', '#f6c23e'],
                        borderRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });

            chartAfternoon = new Chart(ctxAfternoon, {
                type: 'bar',
                data: {
                    labels: ["Present", "Absent", "Late"],
                    datasets: [{
                        label: label + " (Afternoon)",
                        data: [afternoon.present, afternoon.absent, afternoon.late],
                        backgroundColor: ['#36b9cc', '#e74a3b', '#f6c23e'],
                        borderRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        }

        // Initial chart
        renderCharts(@json($thisMonth['morning']), @json($thisMonth['afternoon']), "This Month");

        // Attendance button events
        $("#btnThisMonth").on('click', function() {
            $(".btn-group button").removeClass("active");
            $(this).addClass("active");
            $("#monthFilterForm, #dateFilterForm").addClass("d-none");
            renderCharts(@json($thisMonth['morning']), @json($thisMonth['afternoon']), "This Month");
        });

        $("#btnAllTime").on('click', function() {
            $(".btn-group button").removeClass("active");
            $(this).addClass("active");
            $("#monthFilterForm, #dateFilterForm").addClass("d-none");
            renderCharts(@json($allTime['morning']), @json($allTime['afternoon']), "All Time");
        });

        $("#btnSelectMonth").on('click', function() {
            $(".btn-group button").removeClass("active");
            $(this).addClass("active");
            $("#monthFilterForm").removeClass("d-none");
            $("#dateFilterForm").addClass("d-none");
        });

        $("#btnSelectDate").on('click', function() {
            $(".btn-group button").removeClass("active");
            $(this).addClass("active");
            $("#dateFilterForm").removeClass("d-none");
            $("#monthFilterForm").addClass("d-none");
        });

        // AJAX for Select Month
        $("#monthFilterForm").on('submit', function(e) {
            e.preventDefault();
            let month = $("#month").val();
            let year = $("#year").val();

            $.post("{{ route('employees.attendance.summary', $employee->id) }}", {
                _token: "{{ csrf_token() }}",
                month: month,
                year: year
            }, function(data) {
                renderCharts(data.morning, data.afternoon, `${$("#month option:selected").text()} ${year}`);
            });
        });

        // AJAX for Select Date
        $("#dateFilterForm").on('submit', function(e) {
            e.preventDefault();
            let date = $("#date").val();

            $.post("{{ route('employees.attendance.summary', $employee->id) }}", {
                _token: "{{ csrf_token() }}",
                date: date
            }, function(data) {
                renderCharts(data.morning, data.afternoon, `Date: ${date}`);
            });
        });

        // ----------------------------
        // Feedback filter + report JS
        // ----------------------------
        $(document).ready(function() {
            // Activate feedback tab if URL contains #feedback or if filters present
            function activateFeedbackTabIfNeeded() {
                const hash = window.location.hash;
                if (hash === '#feedback' || new URLSearchParams(window.location.search).has('filter_type')) {
                    $('#employeeTab a[href="#feedback"]').tab('show');
                }
            }
            activateFeedbackTabIfNeeded();

            // Filter visibility controls
            function updateFilterVisibility() {
                const type = $('#filter_type').val();
                $('#filter_date_div, #filter_month_div, #filter_year_div, #filter_range_div').addClass('d-none');

                if (type === 'date') {
                    $('#filter_date_div').removeClass('d-none');
                } else if (type === 'month') {
                    $('#filter_month_div').removeClass('d-none');
                    $('#filter_year_div').removeClass('d-none');
                } else if (type === 'year') {
                    $('#filter_year_div').removeClass('d-none');
                } else if (type === 'range') {
                    $('#filter_range_div').removeClass('d-none');
                }
            }

            updateFilterVisibility();

            $('#filter_type').change(function() {
                updateFilterVisibility();
            });

            // Feedback filter submission: update URL query params and reload anchored to #feedback
            $('#feedbackFilterForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const formArray = form.serializeArray();
                const params = new URLSearchParams(window.location.search);

                // Clear existing feedback-related params
                ['filter_type','filter_value','filter_date','filter_month','filter_year','start_date','end_date'].forEach(p => params.delete(p));

                // Add current form values
                formArray.forEach(({name, value}) => {
                    if (value !== undefined && value !== null && value !== '') {
                        params.set(name, value);
                    }
                });

                // Ensure we remove pagination param
                params.delete('page');

                // Build new URL and anchor to #feedback
                const newUrl = `${window.location.pathname}?${params.toString()}#feedback`;
                window.location.href = newUrl;
            });

            // Reset filter -> remove feedback params and reload to #feedback
            $('#resetFilter').on('click', function() {
                const url = new URL(window.location.href);
                ['filter_type','filter_value','filter_date','filter_month','filter_year','start_date','end_date','page'].forEach(p => url.searchParams.delete(p));
                // anchor to feedback
                url.hash = 'feedback';
                window.location.href = url.toString();
            });

            // Excel report form: keep form fields in sync with filter values for convenience
            function syncReportFormWithFilters() {
                // Map filter_type -> report_type suggestion
                const ftype = $('#filter_type').val() || '{{ $filterType }}';
                let suggestedReportType = 'all';
                if (ftype === 'date') suggestedReportType = 'daily';
                else if (ftype === 'month') suggestedReportType = 'monthly';
                else if (ftype === 'year') suggestedReportType = 'yearly';
                else if (ftype === 'range') suggestedReportType = 'range';
                else suggestedReportType = 'all';

                $('#report_type').val(suggestedReportType).trigger('change');

                // set start/end inputs based on filters
                if (ftype === 'date') {
                    $('#excel_start_date').val($('#filter_date').val());
                    $('#excel_end_date').val('');
                } else if (ftype === 'month') {
                    // if filter_month present, create a yyyy-mm-01 format to help exporter
                    const month = $('#filter_month').val();
                    const year = $('#filter_year').val();
                    if (month && year) {
                        const monthStr = month.toString().padStart(2, '0');
                        $('#excel_start_date').val(`${year}-${monthStr}-01`);
                    }
                    $('#excel_end_date').val('');
                } else if (ftype === 'year') {
                    $('#excel_start_date').val($('#filter_year').val());
                    $('#excel_end_date').val('');
                } else if (ftype === 'range') {
                    $('#excel_start_date').val($('#filter_start_date').val());
                    $('#excel_end_date').val($('#filter_end_date').val());
                } else {
                    $('#excel_start_date').val('');
                    $('#excel_end_date').val('');
                }
            }

            // run sync on load
            syncReportFormWithFilters();

            // keep in sync when filters change
            $('#filter_type, #filter_date, #filter_month, #filter_year, #filter_start_date, #filter_end_date').on('change', syncReportFormWithFilters);

            // Excel form controls: show/hide start/end inputs based on selected report type
            const reportTypeSelect = document.getElementById('report_type');
            const startDateGroup = document.getElementById('excel_start_date_group');
            const endDateGroup = document.getElementById('excel_end_date_group');
            const startDateInput = document.getElementById('excel_start_date');
            const endDateInput = document.getElementById('excel_end_date');

            function updateExcelFormFields() {
                const reportType = reportTypeSelect.value;

                switch (reportType) {
                    case 'daily':
                        startDateGroup.style.display = 'block';
                        endDateGroup.style.display = 'none';
                        startDateGroup.querySelector('label').textContent = 'Specific Date';
                        startDateInput.type = 'date';
                        break;

                    case 'monthly':
                        startDateGroup.style.display = 'block';
                        endDateGroup.style.display = 'none';
                        startDateGroup.querySelector('label').textContent = 'Select Month (uses first day)';
                        startDateInput.type = 'month';
                        break;

                    case 'yearly':
                        startDateGroup.style.display = 'block';
                        endDateGroup.style.display = 'none';
                        startDateGroup.querySelector('label').textContent = 'Select Year';
                        startDateInput.type = 'number';
                        startDateInput.min = '2000';
                        startDateInput.max = '2100';
                        startDateInput.placeholder = 'YYYY';
                        break;

                    case 'range':
                        startDateGroup.style.display = 'block';
                        endDateGroup.style.display = 'block';
                        startDateGroup.querySelector('label').textContent = 'Start Date';
                        startDateInput.type = 'date';
                        break;

                    case 'all':
                        startDateGroup.style.display = 'none';
                        endDateGroup.style.display = 'none';
                        break;

                    default:
                        startDateGroup.style.display = 'none';
                        endDateGroup.style.display = 'none';
                }
            }

            updateExcelFormFields();
            reportTypeSelect.addEventListener('change', updateExcelFormFields);

            // Excel form validation
            document.getElementById('excelReportForm').addEventListener('submit', function(e) {
                const reportType = reportTypeSelect.value;
                const startDate = startDateInput.value;
                const endDate = endDateInput.value;

                if (reportType !== 'all') {
                    if (!startDate) {
                        e.preventDefault();
                        alert('Please select a start date (or month/year depending on selected report type).');
                        return;
                    }

                    if (reportType === 'range' && !endDate) {
                        e.preventDefault();
                        alert('Please select an end date for the range report.');
                        return;
                    }

                    if (reportType === 'range' && startDate && endDate) {
                        const start = new Date(startDate);
                        const end = new Date(endDate);
                        if (start > end) {
                            e.preventDefault();
                            alert('End date must be after start date.');
                            return;
                        }
                    }
                }
            });
        });
    </script>

    @if($totalFeedbacks > 0)
        <script>
            // Single pie chart initialization (keeps code tidy and avoids duplicates)
            (function() {
                const ctx = document.getElementById('ratingPieChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Low Ratings (≤ 2)', 'Medium Ratings (3)', 'High Ratings (≥ 4)'],
                        datasets: [{
                            data: [
                                {{ $lowRatingsCount ?? 0 }},
                                {{ $mediumRatingsCount ?? 0 }},
                                {{ $highRatingsCount ?? 0 }}
                            ],
                            backgroundColor: ['#E74C3C', '#3498DB', '#27AE60'],
                            borderColor: ['#C0392B', '#2980B9', '#229954'],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = {{ $totalFeedbacks }};
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif
@endpush
