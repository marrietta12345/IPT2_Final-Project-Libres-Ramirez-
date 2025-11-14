@extends('layouts.admin')
@section('title','DASHBOARD')
@section('content')
    <style>
        /* Dashboard-only: keep page static (no scroll) on desktop */
        html, body { height: 100%; overflow: hidden; }
        @media (max-width: 991.98px) {
            /* allow scrolling on small screens if content overflows */
            html, body { overflow: auto; }
        }
    </style>
    <div class="p-3" style="height:calc(100vh - 60px);overflow:hidden;">
        <div class="d-flex flex-column h-100 gap-3">
            <!-- Top Row: Student and Faculty Reports -->
            <div class="row g-3" style="flex:0 0 auto;">
                <!-- Student Report -->
                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold" style="font-size:14px;">Student Report</h6>
                            <select class="form-select form-select-sm" style="width:auto;font-size:11px;" id="studentSemester">
                                <option>Current Semester</option>
                                <option>First Semester</option>
                                <option>Second Semester</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <div id="total-students" class="fw-bold text-purple" style="font-size:24px;">0</div>
                            <div class="small text-muted" style="font-size:11px;">Total Student</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:180px;height:180px;">
                                <canvas id="studentChart"></canvas>
                            </div>
                            <div class="flex-grow-1">
                                <div class="mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:10px;height:10px;border-radius:2px;background:#10b981;"></div>
                                        <span style="font-size:11px;">Enrolled</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:10px;height:10px;border-radius:2px;background:#ef4444;"></div>
                                        <span style="font-size:11px;">Inactive</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button class="btn btn-sm p-1 js-export" data-type="students" title="Export (CSV / Image)" style="color:#2563eb;">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/>
                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Faculty Report -->
                <div class="col-md-6">
                    <div class="border rounded-3 p-3" style="background:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold" style="font-size:14px;">Faculty Report</h6>
                            <select class="form-select form-select-sm" style="width:auto;font-size:11px;" id="facultySemester">
                                <option>Current Semester</option>
                                <option>First Semester</option>
                                <option>Second Semester</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <div id="total-faculty" class="fw-bold text-purple" style="font-size:24px;">0</div>
                            <div class="small text-muted" style="font-size:11px;">Total Faculty</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:180px;height:180px;">
                                <canvas id="facultyChart"></canvas>
                            </div>
                            <div class="flex-grow-1">
                                <div class="mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:10px;height:10px;border-radius:2px;background:#8b5cf6;"></div>
                                        <span style="font-size:11px;">Full-time</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:10px;height:10px;border-radius:2px;background:#ec4899;"></div>
                                        <span style="font-size:11px;">Inactive</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button class="btn btn-sm p-1 js-export" data-type="faculty" title="Export (CSV / Image)" style="color:#2563eb;">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/>
                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Course & Department Trends (Full Width) -->
            <div style="flex:1 1 auto;min-height:0;">
                <div class="border rounded-3 p-3 h-100 d-flex flex-column" style="background:#fff;">
                    <div class="mb-2">
                        <h6 class="mb-0 fw-bold" style="font-size:14px;">Courses & Departments Overview</h6>
                        <div class="d-flex gap-2 align-items-center">
                            <small class="text-muted" style="font-size:10px;">First Semester</small>
                            <span style="color:#e0e0e0;">•</span>
                            <small class="text-muted" style="font-size:10px;" id="academic-year">2025-2026</small>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div id="total-courses-trend" class="fw-bold text-purple" style="font-size:24px;">0</div>
                        <div class="small text-muted" style="font-size:11px;">Total Courses Enrolled</div>
                    </div>
                    <div style="flex:1;min-height:0;position:relative;">
                        <canvas id="trendChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2" style="border-top:1px solid #f0f0f0;">
                        <div class="d-flex gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:10px;height:10px;border-radius:50%;background:#2563eb;"></div>
                                <span style="font-size:11px;">Courses</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:10px;height:10px;border-radius:50%;background:#ec4899;"></div>
                                <span style="font-size:11px;">Departments</span>
                            </div>
                        </div>
                        <button class="btn btn-sm p-1 js-export" data-type="trend" title="Export (CSV / Image)" style="color:#2563eb;">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/>
                                <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function init(){
            function tryInitDashboard(){
                if (window.AdminPages && typeof window.AdminPages.initDashboard === 'function') {
                    window.AdminPages.initDashboard();
                    return true;
                }
                return false;
            }
            if (!tryInitDashboard()) setTimeout(tryInitDashboard, 100);
        })();
    </script>
@endsection


