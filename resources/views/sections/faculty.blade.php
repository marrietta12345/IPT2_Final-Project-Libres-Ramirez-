@extends('layouts.admin')
@section('title','FACULTY')
@section('content')
    <style>
        .faculty-tabs {
            display: flex;
            gap: 0;
            margin-bottom: 0;
        }
        .faculty-tab {
            padding: 12px 32px;
            background: #e5e7eb;
            border: none;
            color: #6b7280;
            font-weight: 500;
            cursor: pointer;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .faculty-tab.active {
            background: #fff;
            color: #4f46e5;
        }
        .faculty-content {
            background: #fff;
            border-radius: 0 12px 12px 12px;
            padding: 24px;
        }
        .action-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .btn-purple {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .btn-purple:hover {
            background: #1d4ed8;
            color: white;
        }
        .btn-outline-purple {
            background: white;
            color: #2563eb;
            border: 1px solid #2563eb;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .faculty-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .faculty-table thead {
            background: #2563eb;
            color: white;
        }
        .faculty-table thead th {
            padding: 14px 16px;
            font-weight: 600;
            font-size: 14px;
            text-align: left;
        }
        .faculty-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }
        .faculty-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }
        .faculty-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }
        .faculty-table tbody tr:hover {
            background: #faf5ff;
        }
        .app-id-badge {
            background: #4b5563;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .faculty-name {
            color: #2563eb;
            font-weight: 500;
        }
        .view-doc-link {
            color: #3b82f6;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }
        .dept-text {
            color: #2563eb;
            font-weight: 500;
        }
        .edu-text {
            color: #2563eb;
        }
        .status-active {
            background: #22c55e;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .status-graduated {
            background: #f97316;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .status-inactive {
            background: #ef4444;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .search-input {
            padding: 8px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            width: 250px;
        }
    </style>
    <div class="p-3">
        <div id="facultyFlash" class="d-none"></div>
        
        <!-- Tabs -->
        <div class="faculty-tabs">
            <button class="faculty-tab active">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                </svg>
                Faculty Data
            </button>
            <button class="faculty-tab">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                    <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                </svg>
                Archive
            </button>
        </div>

        <!-- Content -->
        <div class="faculty-content">
            <!-- Action Bar -->
            <div class="action-bar">
                <input id="searchInput" type="search" class="search-input" placeholder="Search Student...">
                <button class="btn btn-sm" style="background:#f3f4f6;border:none;padding:8px 12px;">
                    <svg width="20" height="20" fill="#6b7280" viewBox="0 0 16 16">
                        <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                    </svg>
                </button>
                <button class="btn btn-sm" style="background:#f3f4f6;border:none;padding:8px 12px;">
                    <svg width="20" height="20" fill="#6b7280" viewBox="0 0 16 16">
                        <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                    </svg>
                </button>
                <button class="btn-purple" data-bs-toggle="modal" data-bs-target="#addFacultyModal">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    New Faculty
                </button>
                <button class="btn-purple">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z"/>
                        <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z"/>
                    </svg>
                    Update Reports
                </button>
                <button class="btn-purple" id="archiveSelectedBtn">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                    </svg>
                    Archive Selected
                </button>
            </div>

            <!-- Table -->
            <div class="table-responsive" id="facultyDataTable">
                <table class="faculty-table" id="facultyTable">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox" id="selectAll"></th>
                            <th>Application ID</th>
                            <th>Fullname</th>
                            <th>Assigned Courses</th>
                            <th>Department</th>
                            <th>Educational Background</th>
                            <th>Class Availability</th>
                            <th>Date Hired</th>

                            
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <!-- Archive Table -->
            <div class="table-responsive" id="archiveTable" style="display:none;">
                <table class="faculty-table">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox" id="selectAllArchive"></th>
                            <th>Application ID</th>
                            <th>Fullname</th>
                            <th>Department</th>
                            <th>Date Archived</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="archiveTableBody"></tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div style="font-size: 14px; color: #6b7280;">Page 1: Records 1-6</div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm" style="border: 1px solid #e5e7eb; background: white;">
                        <svg width="16" height="16" fill="#6b7280" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                        </svg>
                    </button>
                    <button class="btn btn-sm" style="border: 2px solid #4f46e5; background: white; color: #4f46e5; min-width: 36px;">1</button>
                    <button class="btn btn-sm" style="border: 1px solid #e5e7eb; background: white;">
                        <svg width="16" height="16" fill="#6b7280" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Faculty Modal -->
    <div class="modal fade" id="addFacultyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Faculty</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addFacultyForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Application ID</label>
                                <input name="application_id" type="text" class="form-control" placeholder="11900001356" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input name="name" type="text" class="form-control" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" placeholder="faculty@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <select name="department" id="addFacultyDepartment" class="form-select" required>
                                    <option value="">Select department</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Assigned Courses</label>
                                <input name="assigned_courses" type="text" class="form-control" placeholder="e.g., CS101, CS102">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Educational Background</label>
                                <input name="educational_background" type="text" class="form-control" placeholder="Master's in Computer Science" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Class Availability</label>
                                <select name="status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="graduated">Graduated</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date Hired</label>
                                <input name="date_hired" type="datetime-local" class="form-control" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="createFacultyBtn" type="button" class="btn btn-primary">Create</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Faculty Modal -->
    <div class="modal fade" id="editFacultyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Faculty</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editFacultyForm">
                        <input type="hidden" name="id" />
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Name</label>
                                <input name="name" type="text" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Department</label>
                                <select name="department" id="editFacultyDepartment" class="form-select">
                                    <option value="">Select department</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveFacultyBtn" type="button" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            if (window.AdminPages && window.AdminPages.initFacultyPage) {
                window.AdminPages.initFacultyPage();
            }
        });
    </script>
    <script>
        (function(){
            // Tab switching
            const tabs = document.querySelectorAll('.faculty-tab');
            const facultyDataTable = document.getElementById('facultyDataTable');
            const archiveTable = document.getElementById('archiveTable');
            
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    if (index === 0) {
                        // Faculty Data tab
                        facultyDataTable.style.display = 'block';
                        archiveTable.style.display = 'none';
                    } else {
                        // Archive tab
                        facultyDataTable.style.display = 'none';
                        archiveTable.style.display = 'block';
                        loadArchivedData();
                    }
                });
            });

            // Search filter
            const input = document.getElementById('searchInput');
            const tbody = document.querySelector('#facultyTable tbody');
            function applyFilter(){
                const q = (input?.value || '').toLowerCase();
                if (tbody) {
                tbody.querySelectorAll('tr').forEach(tr => {
                        const name = tr.dataset.name || '';
                        const visible = !q || name.includes(q);
                    tr.style.display = visible ? '' : 'none';
                    });
                }
            }
            if (input) input.addEventListener('input', applyFilter);

            // Select all checkboxes
            const selectAll = document.getElementById('selectAll');
            if (selectAll) {
                selectAll.addEventListener('change', (e) => {
                    const checkboxes = tbody.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(cb => cb.checked = e.target.checked);
                });
            }

            const selectAllArchive = document.getElementById('selectAllArchive');
            if (selectAllArchive) {
                selectAllArchive.addEventListener('change', (e) => {
                    const archiveBody = document.getElementById('archiveTableBody');
                    const checkboxes = archiveBody.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(cb => cb.checked = e.target.checked);
                });
            }

            // Archive selected items
            const archiveSelectedBtn = document.getElementById('archiveSelectedBtn');
            if (archiveSelectedBtn) {
                archiveSelectedBtn.addEventListener('click', async () => {
                    const selected = Array.from(tbody.querySelectorAll('input[type="checkbox"]:checked'))
                        .filter(cb => cb.id !== 'selectAll')
                        .map(cb => cb.closest('tr').dataset.id);
                    
                    if (selected.length === 0) {
                        alert('Please select at least one faculty member to archive');
                        return;
                    }
                    
                    if (confirm(`Archive ${selected.length} faculty member(s)?`)) {
                        try {
                            // Archive each selected item
                            for (const id of selected) {
                                await fetch(`/api/faculty/${id}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    },
                                    body: JSON.stringify({ archived: true })
                                });
                            }
                            alert('Faculty members archived successfully');
                            location.reload();
                        } catch (error) {
                            console.error('Error archiving faculty:', error);
                            alert('Error archiving faculty members');
                        }
                    }
                });
            }

            // Load archived data
            window.archivedData = [];
            
            async function loadArchivedData() {
                try {
                    const response = await fetch('/api/faculty?archived=true');
                    const data = await response.json();
                    window.archivedData = data;
                    renderArchivedTable(data);
                } catch (error) {
                    console.error('Error loading archived data:', error);
                }
            }

            function renderArchivedTable(data) {
                const archiveBody = document.getElementById('archiveTableBody');
                if (!archiveBody) return;
                
                archiveBody.innerHTML = data.map(f => `
                    <tr data-id="${f.id}">
                        <td><input type="checkbox" class="archive-checkbox"></td>
                        <td><span class="app-id-badge">${f.faculty_id || f.application_id || f.id}</span></td>
                        <td><span class="faculty-name">${f.name || 'Unknown'}</span></td>
                        <td><span class="dept-text">${f.department || 'N/A'}</span></td>
                        <td>${f.updated_at ? new Date(f.updated_at).toLocaleString() : 'N/A'}</td>
                        <td>
                            <button class="btn btn-sm btn-success restore-btn" data-id="${f.id}">Restore</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${f.id}">Delete</button>
                        </td>
                    </tr>
                `).join('');

                // Add event listeners for restore and delete buttons
                archiveBody.querySelectorAll('.restore-btn').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.target.dataset.id;
                        if (confirm('Restore this faculty member?')) {
                            try {
                                await fetch(`/api/faculty/${id}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    },
                                    body: JSON.stringify({ archived: false })
                                });
                                alert('Faculty member restored successfully');
                                location.reload();
                            } catch (error) {
                                console.error('Error restoring faculty:', error);
                                alert('Error restoring faculty member');
                            }
                        }
                    });
                });

                archiveBody.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.target.dataset.id;
                        if (confirm('Permanently delete this faculty member? This cannot be undone.')) {
                            try {
                                await fetch(`/api/faculty/${id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    }
                                });
                                alert('Faculty member deleted successfully');
                                loadArchivedData();
                            } catch (error) {
                                console.error('Error deleting faculty:', error);
                                alert('Error deleting faculty member');
                            }
                        }
                    });
                });
            }
        })();
    </script>
@endsection


