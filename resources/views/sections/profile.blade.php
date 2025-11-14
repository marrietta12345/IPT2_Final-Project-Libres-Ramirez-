@extends('layouts.admin')
@section('title','PROFILE')
@section('content')
    <style>
        .profile-card { background:#fff;border-radius:12px; }
        .profile-header { background:#2563eb;color:#fff;border-radius:12px 12px 0 0;padding:14px 18px;font-weight:600; }
        .avatar-lg { width:56px;height:56px;border-radius:50%;object-fit:cover; }
        .muted { color:#6b7280; }
        .field-label { font-size:12px;color:#6b7280;margin-bottom:6px; }
    </style>
    <div class="p-3">
        <div class="profile-card shadow-sm">
            <div class="profile-header">Profile Information</div>
            <div class="p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-12 col-md-4 d-flex align-items-center gap-3">
                        <img class="avatar-lg js-avatar" src="{{ auth()->user()->avatar_path ? asset(auth()->user()->avatar_path) : asset('images/515436993_1144062507751834_1121995578908054166_n.png') }}" alt="avatar" style="cursor:pointer;">
                        <div>
                            <div id="pi-name" class="fw-semibold">—</div>
                        </div>
                    </div>
                </div>

                <form id="profileForm" class="mt-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="field-label">First Name</div>
                            <input name="first" type="text" class="form-control" placeholder="First name">
                        </div>
                        <div class="col-md-4">
                            <div class="field-label">Middle Name</div>
                            <input name="middle" type="text" class="form-control" placeholder="Middle name">
                        </div>
                        <div class="col-md-4">
                            <div class="field-label">Last Name</div>
                            <input name="last" type="text" class="form-control" placeholder="Last name">
                        </div>

                        <div class="col-md-4">
                            <div class="field-label">Gender</div>
                            <select name="gender" class="form-select">
                                <option value="">Gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <div class="field-label">Home Address</div>
                            <input name="address" type="text" class="form-control" placeholder="Home address">
                        </div>

                        <div class="col-md-6">
                            <div class="field-label">Email</div>
                            <input name="email" type="email" class="form-control" placeholder="email@example.com">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button id="saveProfileBtn" type="button" class="btn btn-primary">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Basic dynamic wiring to current user
        (function(){
            const form = document.getElementById('profileForm');
            const btn = document.getElementById('saveProfileBtn');
            const avatar = document.querySelector('.js-avatar');
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.accept = 'image/*';
            fileInput.className = 'd-none';
            document.body.appendChild(fileInput);
            function partsFromName(name){
                const p = (name||'').trim().split(/\s+/);
                return { first: p[0]||'', middle: p.length>2? p.slice(1,-1).join(' ') : (p[1]||''), last: p.length? p[p.length-1] : '' };
            }
            function nameFromParts(f,m,l){
                return [f||'', m||'', l||''].filter(Boolean).join(' ').replace(/\s+/g,' ').trim();
            }
            async function load(){
                try {
                    const res = await fetch('/api/me', { headers: { 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' }, credentials: 'same-origin' });
                    const me = await res.json();
                    const parts = partsFromName(me.name||'');
                    form.elements['first'].value = parts.first;
                    form.elements['middle'].value = parts.middle;
                    form.elements['last'].value = parts.last;
                    if (form.elements['email']) form.elements['email'].value = me.email||'';
                    document.getElementById('pi-name').textContent = me.name || '—';
                } catch(e){ console.error(e); }
            }
            load();
            if (avatar) {
                avatar.addEventListener('click', () => fileInput.click());
                fileInput.addEventListener('change', async () => {
                    if (!fileInput.files || !fileInput.files[0]) return;
                    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const fd = new FormData();
                    fd.append('avatar', fileInput.files[0]);
                    try {
                        const res = await fetch('/api/me/avatar', { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: fd });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data && data.message ? data.message : 'Upload failed');
                        if (data && data.url) {
                            document.querySelectorAll('img[data-role="avatar-img"]').forEach(img => img.src = data.url);
                            avatar.src = data.url;
                        }
                    } catch (e) { alert(e.message || 'Failed to upload image'); }
                    finally { fileInput.value = ''; }
                });
            }
            btn.addEventListener('click', async function(){
                btn.disabled = true;
                try {
                    const body = {
                        name: nameFromParts(form.elements['first'].value, form.elements['middle'].value, form.elements['last'].value),
                        email: form.elements['email'].value
                    };
                    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const res = await fetch('/api/me', { method:'PUT', headers:{ 'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN': token, 'X-Requested-With':'XMLHttpRequest' }, credentials: 'same-origin', body: JSON.stringify(body) });
                    const text = await res.text();
                    let data; try { data = text ? JSON.parse(text) : {}; } catch(_) {}
                    if (!res.ok) throw new Error((data&&data.message)||text||'Failed');
                    document.getElementById('pi-name').textContent = body.name;
                    alert('Profile updated');
                } catch(e){ alert(e.message||'Failed'); }
                finally{ btn.disabled = false; }
            });
        })();
    </script>
@endsection


