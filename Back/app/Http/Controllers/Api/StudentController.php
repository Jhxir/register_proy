<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        $students = $query->latest()->paginate($request->per_page ?? 15);

        return response()->json([
            'data'  => $students->items(),
            'meta'  => [
                'total'        => $students->total(),
                'current_page' => $students->currentPage(),
                'last_page'    => $students->lastPage(),
                'per_page'     => $students->perPage(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:120',
            'email'          => 'required|email|unique:students',
            'phone'          => 'nullable|string|max:20',
            'grade'          => 'required|string',
            'section'        => 'required|string',
            'career'         => 'nullable|string|max:80',
            'birth_date'     => 'nullable|date',
            'address'        => 'nullable|string|max:200',
            'guardian_name'  => 'nullable|string|max:120',
            'guardian_phone' => 'nullable|string|max:20',
            'status'         => 'in:active,inactive,pending',
        ]);

        $lastCode = Student::orderByDesc('id')->value('code') ?? 'EST-000';
        $num = (int) substr($lastCode, 4) + 1;
        $data['code'] = 'EST-' . str_pad($num, 3, '0', STR_PAD_LEFT);

        $student = Student::create($data);

        return response()->json($student, 201);
    }

    public function show(Student $student)
    {
        $student->load('courses.teacher', 'grades.course', 'payments');
        return response()->json([
            ...$student->toArray(),
            'avatar'        => $student->avatar,
            'gpa'           => $student->gpa,
            'attendance_pct'=> $student->attendance_pct,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'           => 'sometimes|required|string|max:120',
            'email'          => "sometimes|required|email|unique:students,email,{$student->id}",
            'phone'          => 'nullable|string|max:20',
            'grade'          => 'sometimes|required|string',
            'section'        => 'sometimes|required|string',
            'career'         => 'nullable|string|max:80',
            'birth_date'     => 'nullable|date',
            'address'        => 'nullable|string|max:200',
            'guardian_name'  => 'nullable|string|max:120',
            'guardian_phone' => 'nullable|string|max:20',
            'status'         => 'in:active,inactive,pending',
        ]);

        $student->update($data);

        return response()->json($student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Estudiante eliminado.']);
    }
}
