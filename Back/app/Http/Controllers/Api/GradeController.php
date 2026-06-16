<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $grades = Grade::with('student', 'course')
            ->when($request->filled('student_id'), fn($q) => $q->where('student_id', $request->student_id))
            ->when($request->filled('course_id'),  fn($q) => $q->where('course_id',  $request->course_id))
            ->when($request->filled('period'),      fn($q) => $q->where('period',     $request->period))
            ->latest()
            ->get();

        return response()->json($grades);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'   => 'required|exists:students,id',
            'course_id'    => 'required|exists:courses,id',
            'period'       => 'required|string|max:20',
            'grade1'       => 'nullable|numeric|min:0|max:10',
            'grade2'       => 'nullable|numeric|min:0|max:10',
            'grade3'       => 'nullable|numeric|min:0|max:10',
            'observations' => 'nullable|string',
        ]);

        $grade = Grade::updateOrCreate(
            ['student_id' => $data['student_id'], 'course_id' => $data['course_id'], 'period' => $data['period']],
            $data
        );

        $grade->load('student', 'course');
        return response()->json($grade, 201);
    }

    public function show(Grade $grade)
    {
        $grade->load('student', 'course');
        return response()->json($grade);
    }

    public function update(Request $request, Grade $grade)
    {
        $data = $request->validate([
            'grade1'       => 'nullable|numeric|min:0|max:10',
            'grade2'       => 'nullable|numeric|min:0|max:10',
            'grade3'       => 'nullable|numeric|min:0|max:10',
            'observations' => 'nullable|string',
        ]);

        $grade->update($data);
        return response()->json($grade);
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return response()->json(['message' => 'Calificación eliminada.']);
    }
}
