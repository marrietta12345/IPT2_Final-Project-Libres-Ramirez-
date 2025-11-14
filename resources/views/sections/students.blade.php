@extends('layouts.admin')
@section('title','STUDENTS')
@section('content')
    <style>
        .student-tabs {
            display: flex;
            gap: 0;
            margin-bottom: 0;
        }
        .student-tab {
            padding: 12px 32px;
            background: #e5e7eb;
            border: none;
            color: #6b7280;
            font-weight: 500;
            cursor: pointer;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items-center;
            gap: 8px;
        }
        .student-tab.active {
            background: #fff;
            color: #4f46e5;
        }
        .student-content {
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
            align-items-center;
            gap: 8px;
            font-size: 14px;
        }
        .btn-purple:hover {
            background: #1d4ed8;
            color: white;
        }
        .student-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .student-table thead {
            background: #2563eb;
            color: white;
        }
        .student-table thead th {
            padding: 14px 16px;
            font-weight: 600;
            font-size: 14px;
            text-align: left;
        }
        .student-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }
        .student-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }
        .student-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }
        .student-table tbody tr:hover {
            background: #faf5ff;
        }
        .school-id-badge {
            background: #4b5563;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .student-name {
            color: #2563eb;
            font-weight: 500;
        }
        .course-text {
            color: #2563eb;
            font-weight: 500;
        }
        .dept-text {
            color: #2563eb;
            font-weight: 500;
        }
        .year-text {
            color: #ef4444;
            font-weight: 500;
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
        <div id="studentsFlash" class="d-none"></div>
        
        <!-- Tabs -->
        <div class="student-tabs">
            <button class="student-tab active">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                </svg>
                Student Data
            </button>
            <button class="student-tab">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                    <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                </svg>
                Archive
            </button>
        </div>

        <!-- Content -->
        <div class="student-content">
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
                <button class="btn-purple" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    New Student
                </button>
                <button class="btn-purple" id="archiveSelectedBtn">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                        <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                    </svg>
                    Archive
                </button>
            </div>

            <!-- Table -->
            <div class="table-responsive" id="studentDataTable">
                <table class="student-table" id="studentsTable">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox" id="selectAll"></th>
                            <th>School ID</th>
                            <th>Fullname</th>
                            <th>Course</th>
                            <th>Department</th>
                            <th>Year Level</th>
                            <th>Enrollment Status</th>
                            <th>Entry Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <!-- Archive Table -->
            <div class="table-responsive" id="archiveTable" style="display:none;">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox" id="selectAllArchive"></th>
                            <th>School ID</th>
                            <th>Fullname</th>
                            <th>Course</th>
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

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">School ID</label>
                                <input name="school_id" type="text" class="form-control" placeholder="22100001389" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input name="name" type="text" class="form-control" placeholder="Enter full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" placeholder="student@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Course</label>
                                <select name="course" id="addStudentCourse" class="form-select" required>
                                    <option value="">Select course</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <select name="department" id="addStudentDepartment" class="form-select" required>
                                    <option value="">Select department</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Year Level</label>
                                <select name="year_level" class="form-select" required>
                                    <option value="">Select year level</option>
                                    <option value="First Year">First Year</option>
                                    <option value="Second Year">Second Year</option>
                                    <option value="Third Year">Third Year</option>
                                    <option value="Fourth Year">Fourth Year</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Enrollment Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active">Active</option>
                                    <option value="graduated">Graduated</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Entry Date</label>
                                <input name="entry_date" type="datetime-local" class="form-control" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="createStudentBtn" type="button" class="btn btn-primary">Create</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editStudentForm">
                        <input type="hidden" name="id" />
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Name</label>
                                <input name="name" type="text" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Course</label>
                                <select name="course" id="editStudentCourse" class="form-select">
                                    <option value="">Select course</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Department</label>
                                <select name="department" id="editStudentDepartment" class="form-select">
                                    <option value="">Select department</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Year Level</label>
                                <select name="year_level" class="form-select">
                                    <option value="">Select year</option>
                                    <option value="First Year">First Year</option>
                                    <option value="Second Year">Second Year</option>
                                    <option value="Third Year">Third Year</option>
                                    <option value="Fourth Year">Fourth Year</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active">Active</option>
                                    <option value="graduated">Graduated</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveStudentBtn" type="button" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            if (window.AdminPages && window.AdminPages.initStudentsPage) {
                window.AdminPages.initStudentsPage();
            }
        });
    </script>
    <script>
        (function(){
            // Tab switching
            const tabs = document.querySelectorAll('.student-tab');
            const studentDataTable = document.getElementById('studentDataTable');
            const archiveTable = document.getElementById('archiveTable');
            
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    if (index === 0) {
                        studentDataTable.style.display = 'block';
                        archiveTable.style.display = 'none';
                    } else {
                        studentDataTable.style.display = 'none';
                        archiveTable.style.display = 'block';
                        loadArchivedData();
                    }
                });
            });

            // Search filter
            const input = document.getElementById('searchInput');
            const tbody = document.querySelector('#studentsTable tbody');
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
                        alert('Please select at least one student to archive');
                        return;
                    }
                    
                    if (confirm(`Archive ${selected.length} student(s)?`)) {
                        try {
                            for (const id of selected) {
                                await fetch(`/api/students/${id}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    },
                                    body: JSON.stringify({ archived: true })
                                });
                            }
                            alert('Students archived successfully');
                            location.reload();
                        } catch (error) {
                            console.error('Error archiving students:', error);
                            alert('Error archiving students');
                        }
                    }
                });
            }

            // Load archived data
            window.archivedData = [];
            
            async function loadArchivedData() {
                try {
                    const response = await fetch('/api/students?archived=true');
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
                
                archiveBody.innerHTML = data.map(s => `
                    <tr data-id="${s.id}">
                        <td><input type="checkbox" class="archive-checkbox"></td>
                        <td><span class="school-id-badge">${s.school_id || s.student_no || s.id}</span></td>
                        <td><span class="student-name">${s.name || 'Unknown'}</span></td>
                        <td><span class="course-text">${s.course || 'N/A'}</span></td>
                        <td><span class="dept-text">${s.department || 'N/A'}</span></td>
                        <td>${s.updated_at ? new Date(s.updated_at).toLocaleString() : 'N/A'}</td>
                        <td>
                            <button class="btn btn-sm btn-success restore-btn" data-id="${s.id}">Restore</button>
                            <button class="btn btn-sm btn-danger delete-btn" data-id="${s.id}">Delete</button>
                        </td>
                    </tr>
                `).join('');

                // Add event listeners for restore and delete buttons
                archiveBody.querySelectorAll('.restore-btn').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.target.dataset.id;
                        if (confirm('Restore this student?')) {
                            try {
                                await fetch(`/api/students/${id}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    },
                                    body: JSON.stringify({ archived: false })
                                });
                                alert('Student restored successfully');
                                location.reload();
                            } catch (error) {
                                console.error('Error restoring student:', error);
                                alert('Error restoring student');
                            }
                        }
                    });
                });

                archiveBody.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', async (e) => {
                        const id = e.target.dataset.id;
                        if (confirm('Permanently delete this student? This cannot be undone.')) {
                            try {
                                await fetch(`/api/students/${id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    }
                                });
                                alert('Student deleted successfully');
                                loadArchivedData();
                            } catch (error) {
                                console.error('Error deleting student:', error);
                                alert('Error deleting student');
                            }
                        }
                    });
                });
            }
        })();
    </script>
@endsection


