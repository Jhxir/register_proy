<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $records = AttendanceRecord::with('student', 'course')
            ->when($request->filled('course_id'),  fn($q) => $q->where('course_id',  $request->course_id))
            ->when($request->filled('student_id'), fn($q) => $q->where('student_id', $request->student_id))
            ->when($request->filled('date'),       fn($q) => $q->whereDate('date',   $request->date))
            ->latest('date')
            ->get();

        return response()->json($records);
    }

    public function store(Request $request)
    {
        $request->validate([
            'records'             => 'required|array',
            'records.*.student_id'=> 'required|exists:students,id',
            'records.*.course_id' => 'required|exists:courses,id',
            'records.*.date'      => 'required|date',
            'records.*.status'    => 'required|in:present,absent,late',
            'records.*.notes'     => 'nullable|string',
        ]);

        $saved = [];
        foreach ($request->records as $record) {
            $saved[] = AttendanceRecord::updateOrCreate(
                ['student_id' => $record['student_id'], 'course_id' => $record['course_id'], 'date' => $record['date']],
                ['status' => $record['status'], 'notes' => $record['notes'] ?? null]
            );
        }

        return response()->json($saved, 201);
    }

    public function update(Request $request, AttendanceRecord $attendance)
    {
        $data = $request->validate([
            'status' => 'required|in:present,absent,late',
            'notes'  => 'nullable|string',
        ]);

        $attendance->update($data);
        return response()->json($attendance);
    }

    public function destroy(AttendanceRecord $attendance)
    {
        $attendance->delete();
        return response()->json(['message' => 'Registro eliminado.']);
    }
}
