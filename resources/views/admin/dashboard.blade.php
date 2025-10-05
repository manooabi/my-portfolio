@extends('layouts.admin')

@section('content')
<div class="container">
  <h1 class="my-4">Admin Dashboard</h1>
  <p>Welcome, {{ auth()->user()->name }}.</p>

  <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
    @csrf
    <button class="btn btn-outline-secondary">Logout</button>
  </form>

  <hr>
  <p>Next: we'll add Projects CRUD (admin) and public pages.</p>
</div>
@endsection
