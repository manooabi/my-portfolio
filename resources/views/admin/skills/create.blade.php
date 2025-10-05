@extends('layouts.admin')

@section('title', 'Add Skill')

@section('content')
<h1>Add Skill</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('skills.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="mb-3">
    <label>Skill Title</label>
    <select name="skill_title_id" class="form-control" required>
        <option value="">Select Skill Title</option>
        @foreach($titles as $title)
            <option value="{{ $title->id }}"
                {{ old('skill_title_id', $skill->skill_title_id ?? '') == $title->id ? 'selected' : '' }}>
                {{ $title->name }}
            </option>
        @endforeach
    </select>
</div>

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Level (optional)</label>
        <input type="text" name="level" class="form-control" placeholder="e.g., Beginner, 80%">
    </div>

    <div class="mb-3">
        <label>Icon (optional)</label>
        <input type="file" name="icon" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('skills.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
