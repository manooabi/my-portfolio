@extends('layouts.admin')

@section('title', 'Skill Titles')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Skill Titles</h1>
    <a href="{{ route('skill-titles.create') }}" class="btn btn-primary">Add Skill Title</a>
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
        @foreach($titles as $title)
        <tr>
            <td>{{ $title->id }}</td>
            <td>{{ $title->name }}</td>
            <td>
                <a href="{{ route('skill-titles.edit', $title) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('skill-titles.destroy', $title) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this skill title?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $titles->links() }}
@endsection
