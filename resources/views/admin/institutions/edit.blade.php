@extends('layouts.admin')

@section('title', 'Edit Institution')

@section('content')
<h1>Edit Institution</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('institutions.update', $institution) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Institution Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $institution->name) }}" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('institutions.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
