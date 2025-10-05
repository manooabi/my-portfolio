@extends('layouts.admin')

@section('title', 'Edit Employer')

@section('content')
<h1>Edit Employer</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('employers.update', $employer) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Employer Name</label>
        <input type="text" name="name" class="form-control" value="{{ $employer->name }}" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('employers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
