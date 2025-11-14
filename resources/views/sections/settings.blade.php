@extends('layouts.admin')
@section('title','SYSTEM SETTINGS')
@section('content')
    <style>
        .settings-tabs {
            display: flex;
            gap: 0;
            margin-bottom: 0;
        }
        .settings-tab {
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
        .settings-tab.active {
            background: #fff;
            color: #4f46e5;
        }
        .settings-content {
            background: #fff;
            border-radius: 0 12px 12px 12px;
            padding: 24px;
        }
        .action-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }
        .btn-blue {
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
        .btn-blue:hover {
            background: #1d4ed8;
            color: white;
        }
        .settings-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .settings-table thead {
            background: #2563eb;
            color: white;
        }
        .settings-table thead th {
            padding: 14px 16px;
            font-weight: 600;
            font-size: 14px;
            text-align: left;
        }
        .settings-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }
        .settings-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }
        .settings-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }
        .settings-table tbody tr:hover {
            background: #faf5ff;
        }
        .code-badge {
            background: #4b5563;
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }
        .name-text {
            color: #2563eb;
            font-weight: 500;
        }
        .dept-text {
            color: #2563eb;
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
        <!-- Tabs -->
        <div class="settings-tabs">
            <button class="settings-tab active" data-panel="courses">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M5 2a.5.5 0 0 1 .5-.5c.862 0 1.573.287 2.06.566.174.099.321.198.44.286.119-.088.266-.187.44-.286A4.154 4.154 0 0 1 10.5 1.5a.5.5 0 0 1 .5.5v6.5a.5.5 0 0 1-.5.5h-5a.5.5 0 0 1-.5-.5V2zm1 1v5.5h4V3H6z"/>
                    <path d="M3 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-12zm9 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-12z"/>
                </svg>
                Courses
            </button>
            <button class="settings-tab" data-panel="departments">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zM2.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zM10.5 2a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zM1 10.5A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3zm6.5.5A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3zm1.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5h-3z"/>
                </svg>
                Departments
            </button>
            <button class="settings-tab" data-panel="academic">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                </svg>
                Academic Year
            </button>
        </div>

        <!-- Content -->
        <div class="settings-content">
            <!-- Courses Panel -->
            <div id="panel-courses" class="settings-panel">
                <div class="action-bar">
                    <input type="search" class="search-input" placeholder="Search courses..." id="searchCourses">
                    <button class="btn-blue" type="button" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                        New Course
                    </button>
            </div>
            <div class="table-responsive">
                    <table class="settings-table" id="coursesTable">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                        <tbody></tbody>
                </table>
            </div>
        </div>

            <!-- Departments Panel -->
            <div id="panel-departments" class="settings-panel" style="display:none;">
                <div class="action-bar">
                    <input type="search" class="search-input" placeholder="Search departments..." id="searchDepartments">
                    <button class="btn-blue" type="button" data-bs-toggle="modal" data-bs-target="#addDeptModal">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                        New Department
                    </button>
            </div>
            <div class="table-responsive">
                    <table class="settings-table" id="departmentsTable">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                        <tbody></tbody>
                </table>
            </div>
        </div>

            <!-- Academic Year Panel -->
            <div id="panel-academic" class="settings-panel" style="display:none;">
                <div class="action-bar">
                    <input type="search" class="search-input" placeholder="Search academic years..." id="searchAcademic">
                    <button class="btn-blue" type="button" data-bs-toggle="modal" data-bs-target="#addAyModal">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                        </svg>
                        New Academic Year
                    </button>
            </div>
            <div class="table-responsive">
                    <table class="settings-table" id="academicTable">
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                        <tbody></tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addCourseForm" class="vstack gap-3" onsubmit="return false;">
                        <div>
                            <label class="form-label">Code</label>
                        <input class="form-control" name="code" placeholder="Code (e.g., BSIT)" required>
                        </div>
                        <div>
                            <label class="form-label">Name</label>
                        <input class="form-control" name="name" placeholder="Name" required>
                        </div>
                        <div>
                            <label class="form-label">Department</label>
                        <select class="form-select" name="department">
                                <option value="">Select department (optional)</option>
                            <option value="CSP">CSP</option>
                            <option value="BAP">BAP</option>
                            <option value="ASP">ASP</option>
                            <option value="THMP">THMP</option>
                            <option value="AP">AP</option>
                            <option value="ETP">ETP</option>
                            <option value="TEP">TEP</option>
                            <option value="CJEP">CJEP</option>
                        </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveCourseBtn" class="btn btn-primary" type="button">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addDeptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addDeptForm" class="vstack gap-3" onsubmit="return false;">
                        <div>
                            <label class="form-label">Code</label>
                        <input class="form-control" name="code" placeholder="Code (e.g., CSP)" required>
                        </div>
                        <div>
                            <label class="form-label">Name</label>
                        <input class="form-control" name="name" placeholder="Name" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveDeptBtn" class="btn btn-primary" type="button">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addAyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Academic Year</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addAyForm" class="vstack gap-3" onsubmit="return false;">
                        <div>
                            <label class="form-label">Year</label>
                        <input class="form-control" name="year" placeholder="Year (e.g., 2025-2026)" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveAyBtn" class="btn btn-primary" type="button">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching
        document.addEventListener('DOMContentLoaded', function(){
            const tabs = document.querySelectorAll('.settings-tab');
            const panels = document.querySelectorAll('.settings-panel');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const panelName = tab.dataset.panel;
                    
                    // Update tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    // Update panels
                    panels.forEach(p => p.style.display = 'none');
                    const activePanel = document.getElementById(`panel-${panelName}`);
                    if (activePanel) activePanel.style.display = 'block';
                });
            });

            // Search functionality
            const searchCourses = document.getElementById('searchCourses');
            const searchDepartments = document.getElementById('searchDepartments');
            const searchAcademic = document.getElementById('searchAcademic');
            
            if (searchCourses) {
                searchCourses.addEventListener('input', (e) => {
                    const query = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('#coursesTable tbody tr');
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }
            
            if (searchDepartments) {
                searchDepartments.addEventListener('input', (e) => {
                    const query = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('#departmentsTable tbody tr');
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }
            
            if (searchAcademic) {
                searchAcademic.addEventListener('input', (e) => {
                    const query = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('#academicTable tbody tr');
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(query) ? '' : 'none';
                    });
                });
            }

            // Initialize settings page
            (function wait(){
                if (window.AdminPages && typeof window.AdminPages.initSettings === 'function') {
                    window.AdminPages.initSettings();
                } else {
                    setTimeout(wait, 100);
                }
            })();
        });
    </script>
@endsection


