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
                                <p><strong>Name:</strong> {{ $employee->first_name }} {{ $employee->middle_name }}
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
                                    <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                @endfor
                            </select>
                            <label class="mr-2">Year</label>
                            <select name="year" id="year" class="form-control mr-2">
                                @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                        </form>

                        <!-- Select Date Form -->
                        <form id="dateFilterForm" class="form-inline mb-3 d-none">
                            <label class="mr-2">Date</label>
                            <input type="date" name="date" id="date" class="form-control mr-2">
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

        </div>
    </div>
@endsection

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
    </script>
@endpush
