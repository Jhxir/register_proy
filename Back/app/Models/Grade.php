<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'course_id', 'period', 'grade1', 'grade2', 'grade3', 'final_grade', 'observations',
    ];

    protected $casts = [
        'grade1'      => 'float',
        'grade2'      => 'float',
        'grade3'      => 'float',
        'final_grade' => 'float',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Grade $grade) {
            $vals = array_filter([$grade->grade1, $grade->grade2, $grade->grade3], fn($v) => $v !== null);
            if (count($vals) > 0) {
                $grade->final_grade = round(array_sum($vals) / count($vals), 2);
            }
        });
    }
}
