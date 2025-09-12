@extends('layouts.app')

@section('title', 'Add New Employee')

@section('content')

    @push('css')
        @vite(['resources/css/drop'])
    @endpush

    @stack('css')
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Add New Employee</h1>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <!-- Form Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-user-plus mr-2"></i>Employee Information</h6>
            </div>
            <div class="card-body">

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

                <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Personal Information -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <div class="icon-container me-2">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <h6 class="m-0 fw-bold text-primary">Personal Information</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <!-- First Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="first_name" class="form-label fw-semibold text-dark small">First Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="first_name" name="first_name"
                                    value="" placeholder="Enter first name" required>
                            </div>
                        </div>

                        <!-- Middle Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="middle_name" class="form-label fw-semibold text-dark small">Middle Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="middle_name"
                                    name="middle_name" value="" placeholder="Enter middle name" required>
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="last_name" class="form-label fw-semibold text-dark small">Last Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" id="last_name" name="last_name"
                                    value="" placeholder="Enter last name" required>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="gender" class="form-label fw-semibold text-dark small">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="date_of_birth" class="form-label fw-semibold text-dark small">Date of Birth
                                    <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" id="date_of_birth"
                                    name="date_of_birth" value="" required>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <div class="icon-container me-2">
                                    <i class="fas fa-address-card"></i>
                                </div>
                                <h6 class="m-0 fw-bold text-primary">Contact & Department Information</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="phone_number" class="form-label fw-semibold text-dark small">Phone Number <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-phone text-primary fa-xs"></i>
                                    </span>
                                    <input type="tel" class="form-control form-control-sm" id="phone_number"
                                        name="phone_number" value="" placeholder="+251 91 234 5678" required>
                                </div>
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
                                    <input type="email" class="form-control form-control-sm" id="email"
                                        name="email" value="" placeholder="employee@example.com">
                                </div>
                            </div>
                        </div>

                        <!-- Department -->
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="department_id" class="form-label fw-semibold text-dark small">Department <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light rounded-0 rounded-start">
                                        <i class="fas fa-building text-primary fa-xs"></i>
                                    </span>
                                    <select class="form-control form-control-sm" id="department_id" name="department_id"
                                        required>
                                        <option value="">Select Department</option>
                                        <option value="1">HR</option>
                                        <option value="2">IT</option>
                                        <option value="3">Finance</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Photo Section -->
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center mb-2">
                                <div class="icon-container me-2">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <h6 class="m-0 fw-bold text-primary">Profile Photo</h6>
                            </div>
                            <hr class="mt-1 mb-3">
                        </div>

                        <div class="col-md-8 mx-auto">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <div class="drop-zone mb-3" id="dropZone">
                                        <div id="uploadArea">
                                            <i class="fas fa-cloud-upload-alt upload-icon" id="uploadIcon"></i>
                                            <p class="mb-2 fw-semibold small-text">Drag & drop your photo here</p>
                                            <p class="text-muted small mb-2">or</p>
                                            <div class="w-75 mx-auto">
                                                <input type="file" class="d-none" id="photo" name="photo"
                                                    accept="image/*">
                                                <label for="photo" class="btn btn-sm btn-outline-primary mb-2">Choose
                                                    File</label>
                                                <p class="file-name small text-muted mb-0" id="fileName">No file chosen
                                                </p>
                                            </div>
                                        </div>
                                        <div id="previewArea" class="d-none text-center">
                                            <div class="d-inline-block border rounded p-1">
                                                <img src="" id="imagePreview" alt="Profile preview"
                                                    class="img-fluid rounded w-25 h-auto">
                                                <button type="button" class="btn btn-sm btn-outline-danger mt-1"
                                                    id="clearButton">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <p class="small text-success fw-semibold mt-1" id="successMessage"></p>
                                            <p class="small text-muted" id="fileInfo"></p>
                                        </div>

                                    </div>
                                    <small class="form-text text-muted small">Max file size: 5MB. Accepted formats: jpeg,
                                        png, jpg, gif</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row mt-4">
                        <div class="col-lg-12">
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit"
                                    class="btn btn-primary rounded-pill px-3 py-1 flex-fill flex-sm-grow-0">
                                    <i class="fas fa-user-plus me-1"></i> Register Employee
                                </button>
                                <button type="reset"
                                    class="btn btn-outline-secondary rounded-pill px-3 py-1 flex-fill flex-sm-grow-0">
                                    <i class="fas fa-redo me-1"></i> Reset Form
                                </button>
                                <a href="#"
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
    <script>
        // Show selected file name
        document.getElementById('photo').addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });

        // Calculate age based on date of birth
        document.getElementById('date_of_birth').addEventListener('change', function() {
            const dob = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();

            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            // You can display the age somewhere if needed
            console.log('Calculated age:', age);
        });

        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let valid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        valid = false;
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = form.querySelector('.is-invalid');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('photo');
            const fileName = document.getElementById('fileName');
            const uploadArea = document.getElementById('uploadArea');
            const previewArea = document.getElementById('previewArea');
            const imagePreview = document.getElementById('imagePreview');
            const clearButton = document.getElementById('clearButton');
            const uploadIcon = document.getElementById('uploadIcon');
            const successMessage = document.getElementById('successMessage');
            const fileInfo = document.getElementById('fileInfo');

            // Update file name text and show preview
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    handleFile(this.files[0]);
                }
            });

            // Drag and drop event handlers
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            // Highlight drop area when file is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            function highlight() {
                dropZone.classList.add('drag-over-effect');
                uploadIcon.classList.add('text-primary');
            }

            // Remove highlight when file leaves drop area
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            function unhighlight() {
                dropZone.classList.remove('drag-over-effect');
                uploadIcon.classList.remove('text-primary');
            }

            // Handle dropped files
            dropZone.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length) {
                    handleFile(files[0]);
                }
            }

            function handleFile(file) {
                // Validate file type
                const validImageTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validImageTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPEG, PNG, JPG, GIF).');
                    return;
                }

                // Validate file size (5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size exceeds 5MB limit.');
                    return;
                }

                // Update file name
                fileName.textContent = file.name;
                successMessage.textContent = 'Photo successfully added!';

                // Format file size for display
                const fileSize = formatFileSize(file.size);
                fileInfo.textContent = `${file.name} (${fileSize})`;

                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;

                    // Show preview area and hide upload area
                    uploadArea.classList.add('d-none');
                    previewArea.classList.remove('d-none');

                    // Add success animation
                    imagePreview.classList.add('drop-success');
                    setTimeout(() => {
                        imagePreview.classList.remove('drop-success');
                    }, 1000);
                };
                reader.readAsDataURL(file);
            }

            // Format file size to readable format
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Clear button functionality
            clearButton.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent triggering the file input
                resetFileInput();
            });

            // Clicking on drop zone opens file dialog only if no image is selected
            dropZone.addEventListener('click', function(e) {
                if (e.target !== clearButton && !e.target.closest('.btn-clear')) {
                    fileInput.click();
                }
            });

            // Reset file input function
            function resetFileInput() {
                fileInput.value = '';
                fileName.textContent = 'No file chosen';
                uploadArea.classList.remove('d-none');
                previewArea.classList.add('d-none');
                successMessage.textContent = '';
                fileInfo.textContent = '';
            }

            // Reset file input when form is reset
            const form = document.querySelector('form');
            form.addEventListener('reset', function() {
                setTimeout(resetFileInput, 0);
            });
        });
    </script>
@endpush
