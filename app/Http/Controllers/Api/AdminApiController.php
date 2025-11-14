<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    public function stats()
    {
        $students = \App\Models\Student::where('archived', false)->count();
        $faculty = \App\Models\Faculty::where('archived', false)->count();
        $courses = \App\Models\Course::count();
        $departments = \App\Models\Department::count();
        
        // Student breakdown by status
        $enrolledStudents = \App\Models\Student::where('archived', false)
            ->where('status', 'enrolled')->count();
        $inactiveStudents = \App\Models\Student::where('archived', false)
            ->where('status', 'inactive')->count();
        
        // Faculty breakdown by status
        $fullTimeFaculty = \App\Models\Faculty::where('archived', false)
            ->where('status', 'full-time')->count();
        $partTimeFaculty = \App\Models\Faculty::where('archived', false)
            ->where('status', 'part-time')->count();
        
        // Simulated trend data for courses and departments (last 6 months)
        // In production, this would come from actual historical data
        $courseTrend = [
            ['month' => 'Jan', 'value' => max(1, $courses - 15)],
            ['month' => 'Feb', 'value' => max(1, $courses - 12)],
            ['month' => 'Mar', 'value' => max(1, $courses - 8)],
            ['month' => 'Apr', 'value' => max(1, $courses - 5)],
            ['month' => 'May', 'value' => max(1, $courses - 2)],
            ['month' => 'Jun', 'value' => $courses],
        ];
        
        $departmentTrend = [
            ['month' => 'Jan', 'value' => max(1, $departments - 3)],
            ['month' => 'Feb', 'value' => max(1, $departments - 2)],
            ['month' => 'Mar', 'value' => max(1, $departments - 2)],
            ['month' => 'Apr', 'value' => max(1, $departments - 1)],
            ['month' => 'May', 'value' => max(1, $departments - 1)],
            ['month' => 'Jun', 'value' => $departments],
        ];
        
        return response()->json([
            'students' => $students,
            'faculty' => $faculty,
            'courses' => $courses,
            'departments' => $departments,
            'pending_enrollments' => 0,
            'system_status' => 'OK',
            'year' => '2025-2026',
            'student_breakdown' => [
                'enrolled' => $enrolledStudents,
                'inactive' => $inactiveStudents,
            ],
            'faculty_breakdown' => [
                'full_time' => $fullTimeFaculty,
                'part_time' => $partTimeFaculty,
            ],
            'course_trend' => $courseTrend,
            'department_trend' => $departmentTrend,
        ]);
    }

    // legacy stubs removed; data now served by dedicated controllers
}


