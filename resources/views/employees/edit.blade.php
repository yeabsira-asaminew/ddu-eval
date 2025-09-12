@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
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
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-2 mr-3">
                                    <i class="fas fa-user-circle fa-lg text-white"></i>
                                </div>
                                <h5 class="m-0 font-weight-bold text-primary">Personal Information</h5>
                            </div>
                            <hr class="mt-0">
                        </div>
                    
                        <!-- First Name -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="first_name" class="font-weight-bold text-dark">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name"
                                    class="form-control form-control-lg @error('first_name') is-invalid @enderror"
                                    value="{{ old('first_name', $employee->first_name) }}" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="middle_name" class="font-weight-bold text-dark">Middle Name <span class="text-danger">*</span></label>
                                <input type="text" name="middle_name" id="middle_name"
                                    class="form-control form-control-lg @error('middle_name') is-invalid @enderror"
                                    value="{{ old('middle_name', $employee->middle_name) }}" required>
                                @error('middle_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="last_name" class="font-weight-bold text-dark">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name"
                                    class="form-control form-control-lg @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name', $employee->last_name) }}" required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    
                        <!-- Gender -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="gender" class="font-weight-bold text-dark">Gender <span class="text-danger">*</span></label>
                                <select class="form-control form-control-lg @error('gender') is-invalid @enderror" id="gender"
                                    name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date_of_birth" class="font-weight-bold text-dark">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-lg @error('date_of_birth') is-invalid @enderror"
                                    id="date_of_birth" name="date_of_birth"
                                    value="{{ old('date_of_birth', $employee->date_of_birth) }}" required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-2 mr-3">
                                    <i class="fas fa-address-card fa-lg text-white"></i>
                                </div>
                                <h5 class="m-0 font-weight-bold text-primary">Contact & Department Information</h5>
                            </div>
                            <hr class="mt-0">
                        </div>
                    
                        <!-- Phone -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="phone_number" class="font-weight-bold text-dark">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone text-primary"></i></span>
                                    </div>
                                    <input type="tel" class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                        id="phone_number" name="phone_number"
                                        value="{{ old('phone_number', $employee->phone_number) }}"
                                        placeholder="+251 91 234 5678" required>
                                </div>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="font-weight-bold text-dark">Email Address</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-primary"></i></span>
                                    </div>
                                    <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $employee->email) }}"
                                        placeholder="employee@example.com">
                                </div>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Department -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="department_id" class="font-weight-bold text-dark">Department <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-building text-primary"></i></span>
                                    </div>
                                    <select class="form-control form-control-lg @error('department_id') is-invalid @enderror" id="department_id"
                                        name="department_id" required>
                                        <option value="">Select Department</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ old('department_id', $employee->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Profile Photo Section at Bottom -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary rounded-circle p-2 mr-3">
                                    <i class="fas fa-camera fa-lg text-white"></i>
                                </div>
                                <h5 class="m-0 font-weight-bold text-primary">Profile Photo</h5>
                            </div>
                            <hr class="mt-0">
                        </div>
                        
                        <div class="col-md-8 mx-auto">
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center">
            @if ($employee->photo)
                <div class="mb-3">
                    <!-- Using object-fit from Bootstrap 5.3+ -->
                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="Current Photo" 
                        width="150" height="150" class="rounded-circle object-fit-cover">
                    <p class="text-muted mt-2">Current Photo</p>
                </div>
            @else
                <div class="mb-3">
                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                        style="width: 150px; height: 150px;">
                        <i class="fas fa-user fa-3x text-secondary"></i>
                    </div>
                    <p class="text-muted mt-2">No photo available</p>
                </div>
            @endif
            
            <div class="custom-file w-75 mx-auto">
                <input type="file" class="custom-file-input @error('photo') is-invalid @enderror"
                    id="photo" name="photo" accept="image/*">
                <label class="custom-file-label" for="photo">Choose new photo...</label>
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <small class="form-text text-muted">Max file size: 5MB. Accepted formats: jpeg, png, jpg, gif</small>
        </div>
    </div>
</div>

                    <!-- Form Actions -->
                    <div class="row mt-4">
    <div class="col-lg-12">
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button type="submit" class="btn btn-primary rounded-pill px-3 py-2 flex-fill flex-sm-grow-0">
                <i class="fas fa-user-plus mr-2"></i> Register Employee
            </button>
            <button type="reset" class="btn btn-outline-secondary rounded-pill px-3 py-2 flex-fill flex-sm-grow-0">
                <i class="fas fa-redo mr-2"></i> Reset Form
            </button>
            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 flex-fill flex-sm-grow-0">
                <i class="fas fa-times mr-2"></i> Cancel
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
    <script>
        // Show selected file name
        document.getElementById('photo').addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>
@endpush