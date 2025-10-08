@extends('layouts.admin')

@section('title', 'Personal Info')

@section('content')
<h1>Personal Info</h1>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('personal.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $info->name ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Designation</label>
        <input type="text" name="designation" class="form-control" value="{{ old('designation', $info->designation ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Bio</label>
        <textarea name="bio" class="form-control" rows="4">{{ old('bio', $info->bio ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $info->email ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $info->phone ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $info->address ?? '') }}">
    </div>

 <div class="mb-3">
    <label>Profile Image</label>
    <input type="file" name="profile_image" class="form-control">
    @if($info && $info->profile_image_url)
        <div class="mt-2">
            <img src="{{ $info->profile_image_url }}" width="100" class="img-thumbnail" alt="Profile Image">
            <a href="{{ $info->profile_image_url }}" target="_blank" class="d-block small">View full size</a>
        </div>
    @endif
</div>
    <!-- <div class="mb-3">
        <label>Profile Image</label>
        <input type="file" name="profile_image" class="form-control">
        @if($info && $info->profile_image)
            <img src="{{ asset('storage/'.$info->profile_image) }}" width="100" class="mt-2">
        @endif
    </div> -->
<div class="mb-3">
    <label>Upload CV</label>
    <input type="file" name="cv" class="form-control">
 @if($info && $info->cv_url)
    <a href="{{ $info->cv_url }}" target="_blank" class="mt-2 d-block">View current CV</a>
@endif
</div>

    <h4>Social Links</h4>

    <div class="mb-3">
        <label>LinkedIn</label>
        <input type="url" name="linkedin" class="form-control" value="{{ old('linkedin', $info->social_links['linkedin'] ?? '') }}">
    </div>

    <div class="mb-3">
        <label>GitHub</label>
        <input type="url" name="github" class="form-control" value="{{ old('github', $info->social_links['github'] ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Twitter</label>
        <input type="url" name="twitter" class="form-control" value="{{ old('twitter', $info->social_links['twitter'] ?? '') }}">
    </div>

    <button class="btn btn-success">Update</button>
</form>
@endsection
