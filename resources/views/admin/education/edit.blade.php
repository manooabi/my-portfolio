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
    <label>Institution</label>
    <select name="institution_id" class="form-control" required>
        <option value="">Select Institution</option>
        @foreach($institutions as $institution)
            <option value="{{ $institution->id }}"
                {{ old('institution_id', $education->institution_id ?? '') == $institution->id ? 'selected' : '' }}>
                {{ $institution->name }}
            </option>
        @endforeach
    </select>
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
    <label>Start Year</label>
    <input type="number" name="start_date" class="form-control" min="1900" max="{{ date('Y') }}" value="{{ old('start_date', $education->start_date ? \Carbon\Carbon::parse($education->start_date)->format('Y') : '') }}">
</div>

<div class="mb-3">
    <label>End Year</label>
    <input type="number" name="end_date" class="form-control" min="1900" max="{{ date('Y') }}" value="{{ old('end_date', $education->end_date ? \Carbon\Carbon::parse($education->end_date)->format('Y') : '') }}">
</div>



    <div class="mb-3">
        <label>Pass Category (optional)</label>
        <input type="text" name="pass_category" class="form-control" value="{{ $education->pass_category }}">
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('educations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
