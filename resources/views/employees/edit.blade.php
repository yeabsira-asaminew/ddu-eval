@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

    @push('css')
        @vite(['resources/css/drop'])
    @endpush

    @stack('css')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Employee</h1>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <!-- Form Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-user-edit mr-2"></i>Update Employee Information</h6>
            </div>
            <div class="card-body">

                

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Personal Information -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <h6 class="m-0 fw-bold text-primary">Personal Information</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <!-- First Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="first_name" class="form-label fw-semibold text-dark small">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name"
                                    class="form-control form-control-sm @error('first_name') is-invalid @enderror"
                                    value="{{ old('first_name', $employee->first_name) }}" required>
                                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="middle_name" class="form-label fw-semibold text-dark small">Middle Name <span class="text-danger">*</span></label>
                                <input type="text" name="middle_name" id="middle_name"
                                    class="form-control form-control-sm @error('middle_name') is-invalid @enderror"
                                    value="{{ old('middle_name', $employee->middle_name) }}" required>
                                @error('middle_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="last_name" class="form-label fw-semibold text-dark small">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name"
                                    class="form-control form-control-sm @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name', $employee->last_name) }}" required>
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="gender" class="form-label fw-semibold text-dark small">Gender <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm @error('gender') is-invalid @enderror"
                                    id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="date_of_birth" class="form-label fw-semibold text-dark small">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control form-control-sm @error('date_of_birth') is-invalid @enderror"
                                    id="date_of_birth" name="date_of_birth"
                                    value="{{ old('date_of_birth', $employee->date_of_birth) }}" required>
                                @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <h6 class="m-0 fw-bold text-primary">Contact & Department Information</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="phone_number" class="form-label fw-semibold text-dark small">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-phone text-primary fa-xs"></i>
                                    </span>
                                    <input type="tel" class="form-control form-control-sm @error('phone_number') is-invalid @enderror"
                                        id="phone_number" name="phone_number"
                                        value="{{ old('phone_number', $employee->phone_number) }}"
                                        placeholder="+251 91 234 5678" required>
                                </div>
                                @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="email" class="form-label fw-semibold text-dark small">Email Address</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-envelope text-primary fa-xs"></i>
                                    </span>
                                    <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror"
                                        id="email" name="email"
                                        value="{{ old('email', $employee->email) }}"
                                        placeholder="employee@example.com">
                                </div>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Department -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="department_id" class="form-label fw-semibold text-dark small">Department <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-building text-primary fa-xs"></i>
                                    </span>
                                    <select class="form-control form-control-sm @error('department_id') is-invalid @enderror"
                                        id="department_id" name="department_id" required>
                                        <option value="">Select Department</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ old('department_id', $employee->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="position_id" class="form-label fw-semibold text-dark small">Positions <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-building text-primary fa-xs"></i>
                                    </span>
                                    <select class="form-control form-control-sm @error('position_id') is-invalid @enderror"
                                        id="position_id" name="position_id" required>
                                        <option value="">Select Position</option>
                                        @foreach ($positions as $pos)
                                            <option value="{{ $pos->id }}"
                                                {{ old('position_id', $employee->position_id ?? '') == $pos->id ? 'selected' : '' }}>
                                                {{ $pos->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('position_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                    </div>

                    <!-- Profile Photo Section -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <h6 class="m-0 fw-bold text-primary">Profile Photo</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <div class="col-md-8 mx-auto">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <div class="drop-zone mb-3" id="dropZone">
                                        <div id="uploadArea" class="{{ $employee->photo ? 'd-none' : '' }}">
                                            <i class="fas fa-cloud-upload-alt upload-icon" id="uploadIcon"></i>
                                            <p class="mb-2 fw-semibold small-text">Drag & drop your photo here</p>
                                            <p class="text-muted small mb-2">or</p>
                                            <div class="w-75 mx-auto">
                                                <input type="file" class="d-none" id="photo" name="photo" accept="image/*">
                                                <label for="photo" class="btn btn-sm btn-outline-primary mb-2">Choose File</label>
                                                <p class="file-name small text-muted mb-0" id="fileName">No file chosen</p>
                                            </div>
                                        </div>

                                        <!-- Preview Area -->
                                        <div id="previewArea" class="{{ $employee->photo ? '' : 'd-none' }} text-center">
                                            <div class="d-inline-block border rounded p-1">
                                                <img src="{{ $employee->photo ? asset('storage/'.$employee->photo) : '' }}"
                                                    id="imagePreview" alt="Profile preview"
                                                    class="img-fluid rounded w-25 h-auto">
                                                <button type="button" class="btn btn-sm btn-outline-danger mt-1"
                                                    id="clearButton">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <p class="small text-success fw-semibold mt-1" id="successMessage">
                                                {{ $employee->photo ? 'Current photo loaded' : '' }}
                                            </p>
                                            <p class="small text-muted" id="fileInfo">
                                                {{ $employee->photo ? basename($employee->photo) : '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted small">Max file size: 5MB. Accepted formats: jpeg, png, jpg, gif</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-primary rounded-pill px-3 py-1 flex-fill flex-sm-grow-0">
                                    <i class="fas fa-save me-1"></i> Update Employee
                                </button>
                                <a href="{{ route('employees.index') }}"
                                    class="btn btn-outline-secondary rounded-pill px-3 py-1 flex-fill flex-sm-grow-0">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('employees.partials.employee-script')
@endpush
