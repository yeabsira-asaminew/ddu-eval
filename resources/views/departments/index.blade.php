@extends('layouts.app')

@section('title', "Departments' List")

@section('content')

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Departments' List</h1>
            <a href="{{ route('departments.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="departmentsTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white font-weight-bold">
                            <tr>
                                <th>#</th>
                                <th>Department Name</th>
                                <th>Description</th>
                                <th>Total Employees</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($departments as $department)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $department->name }}</strong>
                                    </td>
                                    <td>
                                        @if ($department->description)
                                            {{ Str::limit($department->description, 80) }}
                                        @else
                                            <span class="text-muted">No description provided</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info badge-pill">
                                            {{ $department->employees_count }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('departments.edit', $department->id) }}"
                                                class="btn btn-info btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#deleteDepartmentModal"
                                                data-department-id="{{ $department->id }}"
                                                data-department-name="{{ $department->name }}"
                                                data-employees-count="{{ $department->employees_count ?? 0 }}"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-building fa-3x mb-3"></i>
                                            <h5>No Departments Found</h5>
                                            <p class="mb-0">There are no departments registered in the system yet.</p>
                                            <a href="{{ route('departments.create') }}" class="btn btn-primary mt-3">
                                                <i class="fas fa-plus"></i> Add First Department
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteDepartmentModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="departmentName" class="text-danger"></strong> department?
                    </p>
                    <div id="employeesWarning" class="alert alert-warning d-none">
                        <i class="fas fa-exclamation-triangle"></i>
                        This department has <strong id="employeesCount"></strong> employees.
                        Deleting it will remove all associated employees and their data.
                    </div>
                    <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteDepartmentForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Department</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <!-- jQuery (needed for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS & Bootstrap Integration -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet" />

    <script>
        $(document).ready(function() {
            $('#departmentsTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search departments..."
                },
                columnDefs: [{
                        orderable: false,
                        targets: [4]
                    }, // Disable sorting for Actions column
                    {
                        className: "text-center",
                        targets: [0, 3]
                    } // Center align ID and Employees columns
                ]
            });

            // Handle delete modal
            // Handle delete modal
            $('#deleteDepartmentModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const departmentId = button.data('department-id');
                const departmentName = button.data('department-name');
                const employeesCount = button.data('employees-count');

                // Set the form action with the specific department ID
                $(this).find('#deleteDepartmentForm').attr('action', '/departments/' + departmentId);
                $(this).find('#departmentName').text(departmentName);

                // Show warning if department has employees
                const employeesWarning = $('#employeesWarning');
                const employeesCountElement = $('#employeesCount');

                if (employeesCount > 0) {
                    employeesCountElement.text(employeesCount);
                    employeesWarning.removeClass('d-none');
                } else {
                    employeesWarning.addClass('d-none');
                }
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .table th {
            border-top: none;
        }

        .btn-group .btn {
            margin: 0 1px;
        }

        .badge-pill {
            font-size: 0.85em;
            padding: 0.4em 0.8em;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.04);
        }
    </style>
@endpush
