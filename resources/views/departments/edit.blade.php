@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Department</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('departments.update', $department->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="font-weight-bold">Name</label>
                    <input type="text" name="name" value="{{ $department->name }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Description</label>
                    <textarea name="description" class="form-control">{{ $department->description }}</textarea>
                </div>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
