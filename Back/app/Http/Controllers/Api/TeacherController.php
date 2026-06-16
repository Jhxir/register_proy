<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::withCount('courses');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('subject', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->get()->map(fn($t) => [
            ...$t->toArray(),
            'avatar'         => $t->avatar,
            'total_students' => $t->total_students,
        ]));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:120',
            'email'     => 'required|email|unique:teachers',
            'phone'     => 'nullable|string|max:20',
            'subject'   => 'required|string|max:80',
            'specialty' => 'nullable|string|max:80',
            'bio'       => 'nullable|string',
            'status'    => 'in:active,inactive',
        ]);

        $lastCode = Teacher::orderByDesc('id')->value('code') ?? 'DOC-000';
        $num = (int) substr($lastCode, 4) + 1;
        $data['code'] = 'DOC-' . str_pad($num, 3, '0', STR_PAD_LEFT);

        $teacher = Teacher::create($data);
        return response()->json($teacher, 201);
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('courses.students');
        return response()->json([
            ...$teacher->toArray(),
            'avatar'         => $teacher->avatar,
            'total_students' => $teacher->total_students,
        ]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name'      => 'sometimes|required|string|max:120',
            'email'     => "sometimes|required|email|unique:teachers,email,{$teacher->id}",
            'phone'     => 'nullable|string|max:20',
            'subject'   => 'sometimes|required|string|max:80',
            'specialty' => 'nullable|string|max:80',
            'bio'       => 'nullable|string',
            'status'    => 'in:active,inactive',
        ]);

        $teacher->update($data);
        return response()->json($teacher);
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return response()->json(['message' => 'Docente eliminado.']);
    }
}
