<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalStudents  = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $totalTeachers  = Teacher::count();
        $activeTeachers = Teacher::where('status', 'active')->count();
        $totalCourses   = Course::count();
        $avgGpa         = round(Grade::whereNotNull('final_grade')->avg('final_grade') ?? 0, 2);

        $totalRevenue   = Payment::where('status', 'paid')->sum('amount');
        $pendingPayments= Payment::where('status', 'pending')->sum('amount');

        $monthlyEnrollment = Student::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(fn($r) => [$r->month => $r->count]);

        $months = [];
        $monthNames = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = ['month' => $monthNames[$m - 1], 'count' => $monthlyEnrollment[$m] ?? 0];
        }

        $gradeDistribution = [
            ['label' => 'Excelente (9-10)', 'value' => Grade::whereNotNull('final_grade')->where('final_grade', '>=', 9)->count(), 'color' => '#10b981'],
            ['label' => 'Bueno (7-8.9)',    'value' => Grade::whereNotNull('final_grade')->whereBetween('final_grade', [7, 8.99])->count(), 'color' => '#6366f1'],
            ['label' => 'Regular (5-6.9)', 'value' => Grade::whereNotNull('final_grade')->whereBetween('final_grade', [5, 6.99])->count(), 'color' => '#f59e0b'],
            ['label' => 'Bajo (<5)',        'value' => Grade::whereNotNull('final_grade')->where('final_grade', '<', 5)->count(), 'color' => '#ef4444'],
        ];

        $total = array_sum(array_column($gradeDistribution, 'value'));
        if ($total > 0) {
            $gradeDistribution = array_map(fn($g) => [
                ...$g,
                'value' => round(($g['value'] / $total) * 100),
            ], $gradeDistribution);
        }

        $recentStudents = Student::latest()->limit(5)->get()->map(fn($s) => [
            'id'     => $s->id,
            'name'   => $s->name,
            'code'   => $s->code,
            'grade'  => $s->grade . '°' . $s->section,
            'gpa'    => $s->gpa,
            'status' => $s->status,
            'avatar' => $s->avatar,
            'career' => $s->career,
        ]);

        return response()->json([
            'totalStudents'    => $totalStudents,
            'activeStudents'   => $activeStudents,
            'totalTeachers'    => $totalTeachers,
            'activeTeachers'   => $activeTeachers,
            'totalCourses'     => $totalCourses,
            'avgGpa'           => $avgGpa,
            'totalRevenue'     => $totalRevenue,
            'pendingPayments'  => $pendingPayments,
            'monthlyEnrollment'=> $months,
            'gradeDistribution'=> $gradeDistribution,
            'recentStudents'   => $recentStudents,
        ]);
    }
}
