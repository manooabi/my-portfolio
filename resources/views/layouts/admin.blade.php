<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel')</title>

    {{-- ✅ Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Optional: Custom styles --}}
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar {
            min-width: 200px;
            max-width: 250px;
            background-color: #343a40;
            min-height: 100vh;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
        .navbar-top {
            background-color: #212529;
        }
        .navbar-top .navbar-brand, .navbar-top .nav-link {
            color: #fff;
        }
        .navbar-top .nav-link:hover {
            color: #adb5bd;
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ✅ Top Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            <div class="d-flex">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        {{-- ✅ Sidebar --}}
        <div class="sidebar d-flex flex-column p-3">
            <h5 class="mb-4">Menu</h5>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item mb-1">
                    <a class="nav-link" href="">Dashboard</a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link" href="{{ route('projects.index') }}">Projects</a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link" href="{{ route('skills.index') }}">Skills</a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link" href="{{ route('personal.edit') }}">Personal Info</a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link" href="{{ route('educations.index') }}">Education</a>
                </li>
            </ul>
        </div>

        {{-- ✅ Main Content --}}
        <div class="content flex-fill">
            @yield('content')
        </div>
    </div>

    {{-- ✅ Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
