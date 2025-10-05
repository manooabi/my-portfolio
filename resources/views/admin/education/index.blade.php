@extends('layouts.admin')

@section('title', 'Education')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Education</h1>
    <a href="{{ route('educations.create') }}" class="btn btn-primary">Add Education</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Institution</th>
            <th>Course Title</th>
            <th>Degree Type</th>
            <th>Start date</th>
            <th>END date</th>
            <th>Pass Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($educations as $edu)
        <tr>
            <td>{{ $edu->id }}</td>
            <td>{{ $edu->institution ? $edu->institution->name : '-' }}</td>
            <td>{{ $edu->course_title }}</td>
            <td>{{ $edu->degree_type }}</td>
         <td>
    {{ $edu->start_date ? \Carbon\Carbon::parse($edu->start_date)->format('Y') : '-' }} -
    {{ $edu->end_date ? \Carbon\Carbon::parse($edu->end_date)->format('Y') : 'Present' }}
</td>

            <td>{{ $edu->pass_category }}</td>
            <td>
                <a href="{{ route('educations.edit', $edu) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('educations.destroy', $edu) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this education?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $educations->links() }}
@endsection
