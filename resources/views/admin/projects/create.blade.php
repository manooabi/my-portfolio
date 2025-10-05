@extends('layouts.admin')

@section('title', 'Add Project')

@section('content')
<h1>Add Project</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
    <label>Employer</label>
    <select name="employer_id" class="form-control" required>
        <option value="">Select Employer</option>
        @foreach($employers as $employer)
            <option value="{{ $employer->id }}"
                {{ old('employer_id', $project->employer_id ?? '') == $employer->id ? 'selected' : '' }}>
                {{ $employer->name }}
            </option>
        @endforeach
    </select>
</div>

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>

    <div class="mb-3">
        <label>URL (optional)</label>
        <input type="url" name="url" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
