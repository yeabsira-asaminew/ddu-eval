@extends('layouts.auth')

@section('title', 'Teachers')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Teachers</h1>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Add New Teacher
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($teachers->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Assigned Surveys</th>
                            <th>Total Responses</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr>
                            <td>
                                <strong>{{ $teacher->name }}</strong>
                            </td>
                            <td>{{ $teacher->email }}</td>
                            <td>
                                @if($teacher->department)
                                <span class="badge bg-info">{{ $teacher->department }}</span>
                                @else
                                <span class="text-muted">Not set</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $teacher->surveyTemplates->count() }} surveys
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $teacher->responses_count ?? 0 }} responses
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('teachers.edit', $teacher) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('teacher-analytics', $teacher) }}" 
                                       class="btn btn-outline-info">
                                        <i class="fas fa-chart-pie"></i>
                                    </a>
                                    <a href="{{ route('responses.by-teacher', $teacher) }}" 
                                       class="btn btn-outline-success">
                                        <i class="fas fa-list"></i>
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" 
                                                onclick="return confirm('Are you sure? This will also delete all responses for this teacher.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                <h4>No teachers yet</h4>
                <p class="text-muted">Add teachers to assign surveys to them</p>
                <a href="{{ route('teachers.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Add First Teacher
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection