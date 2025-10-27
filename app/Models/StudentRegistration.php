<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property-read \App\Models\Enumeration|null $status
 * @property-read \App\Models\Student|null $student
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentRegistration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentRegistration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudentRegistration query()
 * @mixin \Eloquent
 */
class StudentRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'status_id',
        'notes',
        'interview_date',
        'final_result',
        'loa_number',
    ];

    /**
     * Relasi ke Student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relasi ke Enumeration (status PMB)
     */
    public function status()
    {
        return $this->belongsTo(Enumeration::class, 'status_id');
    }
}
