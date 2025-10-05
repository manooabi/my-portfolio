@extends('layouts.admin')

@section('title', 'Add Employer')

@section('content')
<h1>Add Employer</h1>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('employers.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Employer Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('employers.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
