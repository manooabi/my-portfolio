@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Skills</h1>
    <a href="{{ route('skills.create') }}" class="btn btn-primary">Add Skill</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
             <th>Title</th>
            <th>Name</th>
            <th>Level</th>
            <th>Icon</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($skills as $skill)
        <tr>
            <td>{{ $skill->id }}</td>
            <td>{{ $skill->title->name ?? '-' }}</td>
            <td>{{ $skill->name }}</td>
            <td>{{ $skill->level }}</td>
            <td>
                @if($skill->icon)
    <img src="{{ $skill->icon_url }}" alt="{{ $skill->name }}" class="skill-icon" width="50">
                @endif
            </td>
            <td>
                <a href="{{ route('skills.edit', $skill) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('skills.destroy', $skill) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this skill?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $skills->links() }}
@endsection
