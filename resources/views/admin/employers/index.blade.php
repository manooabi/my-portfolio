@extends('layouts.admin')

@section('title', 'Employers')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Employers</h1>
    <a href="{{ route('employers.create') }}" class="btn btn-primary">Add Employer</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employers as $employer)
        <tr>
            <td>{{ $employer->id }}</td>
            <td>{{ $employer->name }}</td>
            <td>
                <a href="{{ route('employers.edit', $employer) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('employers.destroy', $employer) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this employer?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $employers->links() }}
@endsection
