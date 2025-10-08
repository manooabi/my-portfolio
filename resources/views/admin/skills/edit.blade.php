@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')
<h1>Edit Skill</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('skills.update', $skill) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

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
        <input type="text" name="name" class="form-control" value="{{ $skill->name }}" required>
    </div>

    <div class="mb-3">
        <label>Level (optional)</label>
        <input type="text" name="level" class="form-control" value="{{ $skill->level }}">
    </div>

    <div class="mb-3">
        <label>Icon (optional)</label>
        <input type="file" name="icon" class="form-control">
          @if($skill->icon)
    <img src="{{ $skill->icon_url }}" alt="{{ $skill->name }}" class="skill-icon" width="50">
                @endif
        <!-- @if($skill->icon)
            <img src="{{ asset('storage/'.$skill->icon) }}" width="50" class="mt-2">
        @endif -->
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('skills.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
