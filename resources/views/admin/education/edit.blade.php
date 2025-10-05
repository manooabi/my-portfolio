@extends('layouts.admin')

@section('title', 'Edit Education')

@section('content')
<h1>Edit Education</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('educations.update', $education) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Institution Name</label>
        <input type="text" name="institution" class="form-control" value="{{ $education->institution }}" required>
    </div>

    <div class="mb-3">
        <label>Course Title</label>
        <input type="text" name="course_title" class="form-control" value="{{ $education->course_title }}" required>
    </div>

    <div class="mb-3">
        <label>Degree Type</label>
        <input type="text" name="degree_type" class="form-control" value="{{ $education->degree_type }}" required>
    </div>

    <div class="mb-3">
        <label>Duration (optional)</label>
        <input type="text" name="duration" class="form-control" value="{{ $education->duration }}">
    </div>

    <div class="mb-3">
        <label>Pass Category (optional)</label>
        <input type="text" name="pass_category" class="form-control" value="{{ $education->pass_category }}">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('educations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
