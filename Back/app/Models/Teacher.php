<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'email', 'phone', 'subject', 'specialty', 'bio', 'status',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    public function getAvatarAttribute(): string
    {
        $parts = explode(' ', $this->name);
        return strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }

    public function getTotalStudentsAttribute(): int
    {
        return $this->courses()->withCount('students')->get()->sum('students_count');
    }
}
