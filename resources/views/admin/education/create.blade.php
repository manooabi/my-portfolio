@extends('layouts.admin')

@section('title', 'Add Education')

@section('content')
<h1>Add Education</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('educations.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Institution Name</label>
        <input type="text" name="institution" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Course Title</label>
        <input type="text" name="course_title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Degree Type</label>
        <input type="text" name="degree_type" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Duration (optional)</label>
        <input type="text" name="duration" class="form-control" placeholder="e.g., 2018 - 2022">
    </div>

    <div class="mb-3">
        <label>Pass Category (optional)</label>
        <input type="text" name="pass_category" class="form-control" placeholder="e.g., First Class">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('educations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
