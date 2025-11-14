<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Header avatar ring */
        .avatar-ring { width:44px; height:44px; border-radius:50%; padding:3px; background: conic-gradient(#22c55e 300deg, #e5e7eb 0); }
        .avatar-ring img { width:100%; height:100%; border-radius:50%; object-fit:cover; background:#fff; padding:3px; box-shadow:0 0 0 3px #fff inset; }
    </style>
</head>
<body>
    <div class="d-flex" style="min-height:100vh;">
        <!-- Sidebar -->
        <aside class="text-white sidebar-gradient d-flex flex-column" style="width:260px;height:100vh;">
            <div class="p-4 d-flex align-items-center gap-2 border-bottom border-white border-opacity-25">
                <div>
                    <div class="fw-bold">EduAxis Academy</div>
                    <small class="text-white-50"></small>
                </div>
            </div>
            <nav class="p-3 flex-grow-1">
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard">Dashboard</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/faculty') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/faculty') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/faculty">Faculty</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/students') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/students') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/students">Students</a>
                <a class="d-flex align-items-center gap-2 text-decoration-none p-2 rounded mb-2 {{ Request::is('dashboard/settings') ? 'text-white' : 'text-white-50' }}" style="{{ Request::is('dashboard/settings') ? 'background:rgba(255,255,255,.12);' : '' }}" href="/dashboard/settings">System Settings</a>
            </nav>
            <div class="p-3 border-top border-white border-opacity-25">
                <a class="btn btn-outline-light w-100" href="{{ route('logout') }}">Logout</a>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between border-bottom topbar">
                <span class="fw-semibold">@yield('title', 'Dashboard')</span>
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
            @yield('content')
        </main>
    </div>

    <script src="{{ mix('js/app.js') }}"></script>
    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input name="current_password" type="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input name="password" type="password" class="form-control" minlength="8" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Confirm Password</label>
                            <input name="password_confirmation" type="password" class="form-control" minlength="8" required>
                        </div>
                    </form>
                    <div id="changePassFlash" class="small"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="changePasswordBtn" type="button" class="btn btn-primary">Update Password</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Simple handler for change password
        document.addEventListener('DOMContentLoaded', function(){
            var btn = document.getElementById('changePasswordBtn');
            if (!btn) return;
            btn.addEventListener('click', async function(){
                var form = document.getElementById('changePasswordForm');
                var body = Object.fromEntries(new FormData(form).entries());
                var token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                btn.disabled = true;
                try {
                    const res = await fetch('/api/me/change-password', {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With':'XMLHttpRequest' },
                        credentials: 'same-origin',
                        body: JSON.stringify(body)
                    });
                    const text = await res.text();
                    let data; try { data = text ? JSON.parse(text) : {}; } catch(_){ }
                    if (!res.ok) throw new Error((data && data.message) || text || 'Failed');
                    document.getElementById('changePassFlash').className = 'text-success';
                    document.getElementById('changePassFlash').textContent = 'Password updated successfully.';
                    form.reset();
                } catch (e) {
                    document.getElementById('changePassFlash').className = 'text-danger';
                    document.getElementById('changePassFlash').textContent = e.message || 'Failed to update password';
                } finally {
                    btn.disabled = false;
                }
            });
        });
    </script>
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


