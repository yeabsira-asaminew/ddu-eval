@extends('layouts.app')

@section('title', "Employees' List")

@section('content')

    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Employees' List</h1>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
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
                                            <!-- View Button -->
                                            <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-primary"
                                                title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <!-- Edit Button -->
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-info"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <!-- Delete Button that triggers the modal -->
                                            <button type="button" class="btn btn-danger" data-toggle="modal"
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
                                    <td colspan="9" class="text-center py-4">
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
                    <h5 class="modal-title" id="deleteEmployeeModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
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
    <script src="{{ asset('assets/vendor/jdatatables/dataTables.bootstrap4.min.css') }}"></script>

    <script>
        // JavaScript to handle the modal
        document.addEventListener('DOMContentLoaded', function() {
            // When the modal is about to be shown, update its content
            $('#deleteEmployeeModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget); // Button that triggered the modal
                const employeeId = button.data('employee-id');
                const employeeName = button.data('employee-name');

                // Update the modal content
                const modal = $(this);
                modal.find('#employeeName').text(employeeName);

                // Set form action - FIXED: Use the correct route structure
                const form = modal.find('#deleteEmployeeForm');
                form.attr('action', '/employees/' + employeeId);

                // Alternative: Use Laravel route helper (if you have JavaScript route helpers)
                // form.attr('action', '{{ url('employees') }}/' + employeeId);
            });
        });
    </script>
@endpush
