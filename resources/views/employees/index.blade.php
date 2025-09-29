@extends('layouts.app')

@section('title', "Employees' List")

@section('content')

    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Employees' List</h1>
            <a href="{{ route('employees.create') }}" class="btn btn-success btn-sm">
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


                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="employeesTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white font-weight-bold">
                            <tr>
                                <th>Photo</th>
                                <th>Employee Code</th>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td class="text-center">
                                        <img src="{{ $employee->photo ? asset('storage/' . $employee->photo) : asset('images/default-avatar.png') }}"
                                            alt="{{ $employee->first_name }}" class="rounded-circle" width="40"
                                            height="40" style="object-fit: cover;">
                                    </td>
                                    <td>{{ $employee->employee_code }}</td>
                                    <td>{{ $employee->first_name }} {{ $employee->middle_name }} {{ $employee->last_name }}
                                    </td>
                                    <td>{{ $employee->gender }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->date_of_birth)->age }} years</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->phone_number }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('employees.show', $employee->id) }}"
                                                class="btn btn-primary btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employees.edit', $employee->id) }}"
                                                class="btn btn-info btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#deleteEmployeeModal" data-employee-id="{{ $employee->id }}"
                                                data-employee-name="{{ $employee->first_name }} {{ $employee->last_name }}"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <h5>No Employees Found</h5>
                                            <p class="mb-0">There are no employees registered in the system yet.</p>
                                            <a href="{{ route('employees.create') }}" class="btn btn-primary mt-3">
                                                <i class="fas fa-user-plus"></i> Add First Employee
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
    <div class="modal fade" id="deleteEmployeeModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="employeeName"></strong>?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteEmployeeForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Employee</button>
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
            $('#employeesTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search employees..."
                }
            });

            // Handle delete modal
            $('#deleteEmployeeModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const employeeId = button.data('employee-id');
                const employeeName = button.data('employee-name');

                $(this).find('#employeeName').text(employeeName);
                $(this).find('#deleteEmployeeForm').attr('action', '/employees/' + employeeId);
            });
        });
    </script>
@endpush
