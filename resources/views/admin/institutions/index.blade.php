@extends('layouts.admin')

@section('title', 'Institutions')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Institutions</h1>
    <a href="{{ route('institutions.create') }}" class="btn btn-primary">Add Institution</a>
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
        @foreach($institutions as $institution)
        <tr>
            <td>{{ $institution->id }}</td>
            <td>{{ $institution->name }}</td>
            <td>
                <a href="{{ route('institutions.edit', $institution) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('institutions.destroy', $institution) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this institution?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $institutions->links() }}
@endsection
