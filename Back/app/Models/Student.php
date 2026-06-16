<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'email', 'phone', 'grade', 'section', 'career',
        'birth_date', 'address', 'guardian_name', 'guardian_phone', 'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')->withTimestamps();
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getAvatarAttribute(): string
    {
        $parts = explode(' ', $this->name);
        return strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }

    public function getGpaAttribute(): float
    {
        $avg = $this->grades()->whereNotNull('final_grade')->avg('final_grade');
        return round($avg ?? 0, 2);
    }

    public function getAttendancePctAttribute(): float
    {
        $total = $this->attendanceRecords()->count();
        if ($total === 0) return 100;
        $present = $this->attendanceRecords()->whereIn('status', ['present', 'late'])->count();
        return round(($present / $total) * 100, 1);
    }
}
