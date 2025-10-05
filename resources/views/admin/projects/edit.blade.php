@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<h1>Edit Project</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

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
        <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4">{{ $project->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>URL (optional)</label>
        <input type="url" name="url" class="form-control" value="{{ $project->url }}">
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
        @if($project->image)
            <img src="{{ asset('storage/'.$project->image) }}" width="100" class="mt-2">
        @endif
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
