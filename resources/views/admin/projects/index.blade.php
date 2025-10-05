@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Projects</h1>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">Add Project</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
              <th>Employer name</th>
            <th>Title</th>
            <th>Image</th>
            <th>URL</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td>{{ $project->id }}</td>
             <td>{{ $project->employer->name ?? '-' }}</td>
            <td>{{ $project->title }}</td>
            <td>
                @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}" width="80">
                @endif
            </td>
            <td>
                @if($project->url)
                    <a href="{{ $project->url }}" target="_blank">Link</a>
                @endif
            </td>
            <td>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this project?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $projects->links() }}
@endsection
