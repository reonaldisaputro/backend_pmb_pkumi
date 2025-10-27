<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\Enumeration|null $lastEducation
 * @property-read \App\Models\StudentRegistration|null $registration
 * @property-read \App\Models\StudyProgram|null $studyProgram
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Student withoutTrashed()
 * @mixin \Eloquent
 */
class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'birth_place',
        'birth_date',
        'gender',
        'phone_number',
        'family_phone_number',
        'address',
        'last_education',
        'last_education_major',
        'study_program_id',
        'is_active',
    ];

    /**
     * Relasi ke User (1-1)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Study Program
     */
    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /**
     * Relasi ke Enumeration (last education)
     */
    public function lastEducation()
    {
        return $this->belongsTo(Enumeration::class, 'last_education');
    }

    /**
     * Relasi ke StudentRegistration
     */
    public function registration()
    {
        return $this->hasOne(StudentRegistration::class);
    }
}
