<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    use HasFactory;

    /**
     * Mass-assignable fields. user_id is included here because the
     * controller sets it explicitly from auth()->id() - never trust
     * a user_id coming from the form itself (see SubjectController::store).
     */
    protected $fillable = [
        'user_id',
        'name',
        'code',
        'instructor',
        'description',
        'exam_date',
    ];

    /**
     * Casting exam_date to a real Carbon date object lets us call
     * things like $subject->exam_date->format('M j') in Blade views
     * instead of manually parsing a string.
     */
    protected $casts = [
        'exam_date' => 'date',
    ];

    /**
     * Every subject belongs to exactly one user (the student who
     * created it) - this is the "many" side of the User -> Subjects
     * one-to-many relationship from our Phase 0 ERD.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }
    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
