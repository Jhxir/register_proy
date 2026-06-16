<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number', 'student_id', 'concept', 'amount', 'due_date', 'paid_date', 'status', 'notes',
    ];

    protected $casts = [
        'amount'    => 'float',
        'due_date'  => 'date',
        'paid_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
