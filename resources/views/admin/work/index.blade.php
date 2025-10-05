@extends('layouts.admin')

@section('title', 'Work Experience')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Work Experience</h1>
    <a href="{{ route('work-experiences.create') }}" class="btn btn-primary">Add Work Experience</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Employer ID</th>
            <th>Position</th>
            <th>Duration</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($works as $work)
        <tr>
            <td>{{ $work->id }}</td>
            <td>{{ $work->employer_id }}</td>
            <td>{{ $work->position_title }}</td>
            <td>{{ $work->start_date }} - {{ $work->end_date ?? 'Present' }}</td>
            <td>{{ $work->description }}</td>
            <td>
                <a href="{{ route('work-experiences.edit', $work) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('work-experiences.destroy', $work) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this work experience?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $works->links() }}
@endsection
