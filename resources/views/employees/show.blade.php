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

                            <!-- Average Rating Display -->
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
                                        </div>
                                    </div>
                                </div>

                                <!-- Date Filter -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">Filter by Date Range</h6>
                                            <form id="feedbackFilterForm" class="form-inline">
                                                <div class="form-group mr-2 mb-2">
                                                    <select name="filter_type" id="filter_type" class="form-control">
                                                        <option value="date"
                                                            {{ $filterType == 'date' ? 'selected' : '' }}>Specific Date
                                                        </option>
                                                        <option value="month"
                                                            {{ $filterType == 'month' ? 'selected' : '' }}>Month</option>
                                                        <option value="year"
                                                            {{ $filterType == 'year' ? 'selected' : '' }}>Year</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mr-2 mb-2">
                                                    <input type="date" name="filter_date" id="filter_date"
                                                        value="{{ $filterType == 'date' ? $filterValue : date('Y-m-d') }}"
                                                        class="form-control {{ $filterType != 'date' ? 'd-none' : '' }}">
                                                    <select name="filter_month" id="filter_month"
                                                        class="form-control {{ $filterType != 'month' ? 'd-none' : '' }}">
                                                        @for ($m = 1; $m <= 12; $m++)
                                                            <option value="{{ $m }}"
                                                                {{ $filterType == 'month' && $filterValue == $m ? 'selected' : '' }}>
                                                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                    <select name="filter_year" id="filter_year"
                                                        class="form-control {{ $filterType != 'year' ? 'd-none' : '' }}">
                                                        @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                                                            <option value="{{ $y }}"
                                                                {{ ($filterType == 'year' && $filterValue == $y) || ($filterType == 'month' && $filterYear == $y) ? 'selected' : '' }}>
                                                                {{ $y }}
                                                            </option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-primary mb-2">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <button type="button" id="resetFilter"
                                                    class="btn btn-secondary mb-2 ml-1">
                                                    <i class="fas fa-redo"></i> Reset
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Feedback Table -->
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold text-primary">Feedback Records</h6>
                                    <div>
                                        <span class="badge bg-info mr-2">Employee Code:
                                            {{ $employee->employee_code }}</span>
                                        <button id="generatePdf" class="btn btn-sm btn-danger">
                                            <i class="fas fa-file-pdf"></i> Generate PDF Report
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="feedbackTable" width="100%"
                                            cellspacing="0">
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
                                                    <tr>
                                                        <td>{{ $loop->iteration + ($feedbacks->currentPage() - 1) * $feedbacks->perPage() }}
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <span class="mr-2">{{ $feedback->rate }}/5</span>
                                                                <div>
                                                                    @for ($i = 1; $i <= 5; $i++)
                                                                        @if ($i <= $feedback->rate)
                                                                            <i class="fas fa-star text-warning"
                                                                                style="font-size: 0.8rem;"></i>
                                                                        @else
                                                                            <i class="far fa-star text-warning"
                                                                                style="font-size: 0.8rem;"></i>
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
                                                        <td colspan="6" class="text-center">No feedback records found
                                                            for the selected period.</td>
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
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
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
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        // Initial chart
        renderCharts(@json($thisMonth['morning']), @json($thisMonth['afternoon']), "This Month");

        // Button Events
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

        // Feedback Analysis Scripts
        @if ($isHR)
            $(document).ready(function() {
                // Date filter type change
                $('#filter_type').change(function() {
                    const type = $(this).val();
                    $('#filter_date, #filter_month, #filter_year').addClass('d-none');

                    if (type === 'date') {
                        $('#filter_date').removeClass('d-none');
                    } else if (type === 'month') {
                        $('#filter_month').removeClass('d-none');
                        $('#filter_year').removeClass('d-none');
                    } else if (type === 'year') {
                        $('#filter_year').removeClass('d-none');
                    }
                });

                // Filter form submission
                $('#feedbackFilterForm').on('submit', function(e) {
                    e.preventDefault();
                    const formData = $(this).serialize();
                    const url = new URL(window.location.href);

                    // Update URL parameters
                    const params = new URLSearchParams(formData);
                    for (const [key, value] of params) {
                        url.searchParams.set(key, value);
                    }

                    // Remove page parameter when filtering
                    url.searchParams.delete('page');

                    // Reload page with new filters
                    window.location.href = url.toString();
                });

                // Reset filter
                $('#resetFilter').on('click', function() {
                    const url = new URL(window.location.href);
                    // Remove all feedback-related parameters
                    url.searchParams.delete('filter_type');
                    url.searchParams.delete('filter_date');
                    url.searchParams.delete('filter_month');
                    url.searchParams.delete('filter_year');
                    url.searchParams.delete('page');
                    window.location.href = url.toString();
                });

                // Generate PDF Report
                $('#generatePdf').on('click', function() {
                    const btn = $(this);
                    const originalText = btn.html();

                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

                    // Get current filter parameters
                    const filterType = $('#filter_type').val();
                    const filterValue = $('#filter_' + filterType).val();
                    const filterYear = $('#filter_year').val();

                    $.ajax({
                        url: "{{ route('employees.feedback.pdf', $employee->id) }}",
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            filter_type: filterType,
                            filter_value: filterValue,
                            filter_year: filterYear
                        },
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function(data, status, xhr) {
                            // Check if it's actually a PDF
                            const contentType = xhr.getResponseHeader('content-type');

                            if (contentType === 'application/pdf') {
                                // Create blob link and trigger download
                                const blob = new Blob([data], {
                                    type: 'application/pdf'
                                });
                                const url = window.URL.createObjectURL(blob);
                                const a = document.createElement('a');
                                a.href = url;
                                a.download =
                                    'feedback_report_{{ $employee->employee_code }}.pdf';
                                document.body.appendChild(a);
                                a.click();
                                window.URL.revokeObjectURL(url);
                                document.body.removeChild(a);
                            } else {
                                // Handle JSON error response
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    try {
                                        const errorResponse = JSON.parse(e.target.result);
                                        alert('Error: ' + errorResponse.error);
                                    } catch (parseError) {
                                        alert(
                                            'Unexpected error occurred while generating PDF');
                                    }
                                };
                                reader.readAsText(data);
                            }
                        },
                        error: function(xhr, status, error) {
                            let errorMessage = 'Error generating PDF report';

                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                errorMessage = xhr.responseJSON.error;
                            } else if (xhr.status === 403) {
                                errorMessage = 'Unauthorized access';
                            } else if (xhr.status === 404) {
                                errorMessage = 'No data found for selected period';
                            }

                            alert(errorMessage);
                            console.error('PDF Generation Error:', error);
                        },
                        complete: function() {
                            btn.prop('disabled', false).html(originalText);
                        }
                    });
                });
            });
        @endif
    </script>
@endpush
