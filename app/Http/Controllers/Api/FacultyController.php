<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request)
    {
        $query = Faculty::orderBy('id', 'desc');
        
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
            'application_id' => ['nullable','string','max:50'],
            'code' => ['nullable','string','max:50'],
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:faculty,email'],
            'department' => ['nullable','string','max:255'],
            'assigned_courses' => ['nullable','string'],
            'educational_background' => ['nullable','string','max:255'],
            'date_hired' => ['nullable','string'],
            'status' => ['nullable','in:active,inactive,graduated'],
        ]);
        
        // Set defaults
        $data['status'] = $data['status'] ?? 'active';
        $data['archived'] = false;
        
        // Generate code if not provided
        if (empty($data['code'])) {
            $data['code'] = 'FAC-' . str_pad(Faculty::count() + 1, 3, '0', STR_PAD_LEFT);
        }
        
        return Faculty::create($data);
    }

    public function update(Request $request, Faculty $faculty)
    {
        $data = $request->validate([
            'name' => ['sometimes','string','max:255'],
            'email' => ['sometimes','email','unique:faculty,email,'.$faculty->id],
            'department' => ['sometimes','nullable','string','max:255'],
            'assigned_courses' => ['sometimes','nullable','string'],
            'educational_background' => ['sometimes','nullable','string','max:255'],
            'status' => ['sometimes','in:active,inactive,graduated'],
            'archived' => ['sometimes','boolean'],
        ]);
        $faculty->update($data);
        return $faculty;
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();
        return response()->noContent();
    }

    public function restore(Faculty $faculty)
    {
        $faculty->archived = false;
        $faculty->status = 'active';
        $faculty->save();
        return response()->json($faculty);
    }
}


