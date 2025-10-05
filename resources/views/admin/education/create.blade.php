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
        <input type="text" name="course_title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Degree Type</label>
        <input type="text" name="degree_type" class="form-control" required>
    </div>

  @php
    $currentYear = date('Y');
    $startYear = 1900; // earliest selectable year
@endphp

<div class="mb-3">
    <label>Start Year</label>
    <select name="start_date" class="form-control">
        <option value="">Select Start Year</option>
        @for($year = $currentYear; $year >= $startYear; $year--)
            <option value="{{ $year }}" {{ old('start_date') == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endfor
    </select>
</div>

<div class="mb-3">
    <label>End Year</label>
    <select name="end_date" class="form-control">
        <option value="">Select End Year</option>
        @for($year = $currentYear; $year >= $startYear; $year--)
            <option value="{{ $year }}" {{ old('end_date') == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endfor
    </select>
</div>




    <div class="mb-3">
        <label>Pass Category (optional)</label>
        <input type="text" name="pass_category" class="form-control" placeholder="e.g., First Class">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('educations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
