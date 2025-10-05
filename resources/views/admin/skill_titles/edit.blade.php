@extends('layouts.admin')

@section('title', 'Edit Skill Title')

@section('content')
<h1>Edit Skill Title</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('skill-titles.update', $skillTitle) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Skill Title Name</label>
        <input type="text" name="name" class="form-control" value="{{ $skillTitle->name }}" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('skill-titles.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
