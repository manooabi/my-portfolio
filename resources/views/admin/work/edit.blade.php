@extends('layouts.admin')

@section('title', 'Edit Work Experience')

@section('content')
<h1>Edit Work Experience</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('work-experiences.update', $workExperience) }}" method="POST">
    @csrf
    @method('PUT')

  <div class="mb-3">
    <label>Employer</label>
    <select name="employer_id" class="form-control" required>
        <option value="">Select Employer</option>
        @foreach($employers as $employer)
            <option value="{{ $employer->id }}" 
                {{ old('employer_id', $workExperience->employer_id ?? '') == $employer->id ? 'selected' : '' }}>
                {{ $employer->name }}
            </option>
        @endforeach
    </select>
</div>


    <div class="mb-3">
        <label>Position Title</label>
        <input type="text" name="position_title" class="form-control" value="{{ $workExperience->position_title }}" required>
    </div>

    <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" value="{{ $workExperience->start_date }}">
    </div>

    <div class="mb-3">
        <label>End Date (optional)</label>
        <input type="date" name="end_date" class="form-control" value="{{ $workExperience->end_date }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4">{{ $workExperience->description }}</textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('work-experiences.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
