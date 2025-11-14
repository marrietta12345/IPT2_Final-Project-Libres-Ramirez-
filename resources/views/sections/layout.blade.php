@php
    $current = request()->path();
    $isActive = function($path) use ($current) { return str_starts_with($current, ltrim($path, '/')); };
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Section' }}</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .avatar-ring { width:44px; height:44px; border-radius:50%; padding:3px; background: conic-gradient(#22c55e 300deg, #e5e7eb 0); }
        .avatar-ring img { width:100%; height:100%; border-radius:50%; object-fit:cover; background:#fff; padding:3px; box-shadow:0 0 0 3px #fff inset; }
    </style>
</head>
<body>
<div class="d-flex" style="min-height:100vh;">
    <aside class="text-white" style="width:260px;background:linear-gradient(180deg,#1d4ed8,#0ea5e9);">
        <div class="p-4 d-flex align-items-center gap-2 border-bottom border-white border-opacity-25">
            <div style="width:44px;height:44px;border-radius:8px;background:rgba(255,255,255,.15);"></div>
            <div>
                <div class="fw-bold">Admin Portal</div>
                <small class="text-white-50">FSUU</small>
            </div>
        </div>
        <nav class="p-3">
            <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ $isActive('/dashboard') ? 'text-white' : 'text-white-50' }}" style="{{ $isActive('/dashboard') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard">Dashboard</a>
            <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ $isActive('/dashboard/faculty') ? 'text-white' : 'text-white-50' }}" style="{{ $isActive('/dashboard/faculty') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/faculty">Faculty</a>
            <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ $isActive('/dashboard/students') ? 'text-white' : 'text-white-50' }}" style="{{ $isActive('/dashboard/students') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/students">Students</a>
            <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ $isActive('/dashboard/reports') ? 'text-white' : 'text-white-50' }}" style="{{ $isActive('/dashboard/reports') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/reports">Reports</a>
            <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ $isActive('/dashboard/settings') ? 'text-white' : 'text-white-50' }}" style="{{ $isActive('/dashboard/settings') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/settings">System Settings</a>
        </nav>
        <div class="mt-auto p-3">
            <a class="btn btn-outline-light w-100" href="{{ route('logout') }}">Logout</a>
        </div>
    </aside>
    <main class="flex-grow-1">
        <div class="d-flex align-items-center justify-content-between border-bottom" style="padding:14px 20px;background:#fff;">
            <span class="fw-semibold">{{ $title ?? 'Section' }}</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-inline">ADMINISTRATOR</span>
                <div class="dropdown">
                    <button class="btn p-0 border-0 d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background:transparent;">
                        <div class="avatar-ring">
                            <img data-role="avatar-img" src="{{ auth()->user()->avatar_path ? asset(auth()->user()->avatar_path) : asset('images/515436993_1144062507751834_1121995578908054166_n.png') }}" alt="avatar">
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        
                        <li><a class="dropdown-item" href="{{ route('dashboard.profile') }}">Personal Information</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        {{ $slot() }}
    </main>
</div>
<script src="{{ mix('js/app.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var links = document.querySelectorAll('aside nav a');
    links.forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            var href = a.getAttribute('href');
            if (href) window.location.assign(href);
        });
    });
});
</script>
</body>
</html>


