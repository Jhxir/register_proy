<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('teacher')
            ->withCount('students')
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:120',
            'teacher_id'   => 'required|exists:teachers,id',
            'grade'        => 'required|string',
            'section'      => 'required|string',
            'schedule'     => 'nullable|string|max:100',
            'classroom'    => 'nullable|string|max:50',
            'max_students' => 'integer|min:1|max:60',
            'status'       => 'in:active,inactive',
        ]);

        $lastCode = Course::orderByDesc('id')->value('code') ?? 'CUR-000';
        $num = (int) substr($lastCode, 4) + 1;
        $data['code'] = 'CUR-' . str_pad($num, 3, '0', STR_PAD_LEFT);

        $course = Course::create($data);
        $course->load('teacher');
        return response()->json($course, 201);
    }

    public function show(Course $course)
    {
        $course->load('teacher', 'students');
        return response()->json($course);
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name'         => 'sometimes|required|string|max:120',
            'teacher_id'   => 'sometimes|required|exists:teachers,id',
            'grade'        => 'sometimes|required|string',
            'section'      => 'sometimes|required|string',
            'schedule'     => 'nullable|string|max:100',
            'classroom'    => 'nullable|string|max:50',
            'max_students' => 'integer|min:1|max:60',
            'status'       => 'in:active,inactive',
        ]);

        $course->update($data);
        $course->load('teacher');
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Curso eliminado.']);
    }
}
