@extends('layouts.template')

@section('content')
<div class="row mb-3">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <h2 style="font-weight: bold; color: #343a40; margin: 0;">Edit Student</h2>
        
        <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')">
                <i class="fas fa-trash-alt mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger shadow-sm">
        <strong>Whoops!</strong> There were some problems with your input.<br><br>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white shadow-sm rounded p-4">
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="d-flex justify-content-between mb-4">
            <a class="btn btn-outline-primary px-4" href="{{ route('students.index') }}">Back</a>
            <button type="submit" class="btn btn-success px-4">Update</button>
        </div>

        <div class="row">
            <div class="col-md-6 form-group">
                <label><strong>Name</strong></label>
                <input type="text" name="name" value="{{ $student->name }}" class="form-control" placeholder="Name">
            </div>
            <div class="col-md-6 form-group">
                <label><strong>Email</strong></label>
                <input type="email" name="email" value="{{ $student->email }}" class="form-control" placeholder="Email">
            </div>
        </div>

        <div class="form-group mt-2">
            <label><strong>Password</strong></label>
            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
            <small class="text-muted mt-1 d-block">Leave blank to keep current password.</small>
        </div>
        
    </form>
</div>
@endsection