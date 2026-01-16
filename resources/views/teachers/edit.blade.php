@extends('layouts.auth')

@section('title', 'Edit Teacher: ' . $teacher->name)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Teacher</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teachers.update', $teacher) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Teacher Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $teacher->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $teacher->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control @error('department') is-invalid @enderror" 
                                   id="department" name="department" value="{{ old('department', $teacher->department) }}">
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Teacher
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <h5>Assigned Survey Templates</h5>
                    @if($teacher->surveyTemplates->isNotEmpty())
                    <div class="list-group">
                        @foreach($teacher->surveyTemplates as $template)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                {{ $template->title }}
                                @if(!$template->is_active)
                                <span class="badge bg-secondary ms-2">Inactive</span>
                                @endif
                            </div>
                            <a href="{{ route('survey-templates.edit', $template) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">This teacher is not assigned to any survey templates yet.</p>
                    <a href="{{ route('survey-templates.index') }}" class="btn btn-sm btn-outline-primary">
                        Assign Survey Templates
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection