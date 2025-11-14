<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::orderBy('id', 'desc');
        
        // Filter by archived status
        if ($request->has('archived')) {
            $archived = filter_var($request->archived, FILTER_VALIDATE_BOOLEAN);
            $query->where('archived', $archived);
        } else {
            // By default, show only non-archived
            $query->where('archived', false);
        }
        
        return $query->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_id' => ['nullable','string','max:50'],
            'student_no' => ['nullable','string','max:50'],
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:students,email'],
            'course' => ['nullable','string','max:255'],
            'dept' => ['nullable','string','max:255'],
            'department' => ['nullable','string','max:255'],
            'year_level' => ['nullable','string','max:255'],
            'entry_date' => ['nullable','string'],
            'status' => ['nullable','in:active,inactive,graduated'],
        ]);
        
        // Set defaults
        $data['status'] = $data['status'] ?? 'active';
        $data['archived'] = false;
        
        // Generate student_no if not provided
        if (empty($data['student_no']) && empty($data['school_id'])) {
            $data['student_no'] = 'STU-' . str_pad(Student::count() + 1, 5, '0', STR_PAD_LEFT);
        }
        
        // Handle department field (use either dept or department)
        if (!empty($data['department'])) {
            $data['dept'] = $data['department'];
        }
        
        return Student::create($data);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => ['sometimes','string','max:255'],
            'email' => ['sometimes','email','unique:students,email,'.$student->id],
            'course' => ['sometimes','nullable','string','max:255'],
            'dept' => ['sometimes','nullable','string','max:255'],
            'department' => ['sometimes','nullable','string','max:255'],
            'year_level' => ['sometimes','nullable','string','max:255'],
            'status' => ['sometimes','in:active,inactive,graduated'],
            'archived' => ['sometimes','boolean'],
        ]);
        
        // Handle department field
        if (!empty($data['department'])) {
            $data['dept'] = $data['department'];
        }
        
        $student->update($data);
        return $student;
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent();
    }

    public function restore(Student $student)
    {
        $student->archived = false;
        $student->status = 'active';
        $student->save();
        return response()->json($student);
    }
}


