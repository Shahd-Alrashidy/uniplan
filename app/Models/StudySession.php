<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudySession extends Model
{
    use HasFactory;

    /**
     * Laravel guesses table names by pluralizing + snake_casing the
     * class name - "StudySession" would normally guess "study_sessions"
     * automatically, so this line is technically optional. It's left
     * here explicitly so there's no ambiguity reading the code.
     */
    protected $table = 'study_sessions';

    protected $fillable = [
        'user_id',
        'subject_id',
        'start_time',
        'end_time',
        'duration',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Small helper for Blade views to show "2h 15m" instead of just
     * a raw number of minutes, e.g. {{ $session->formattedDuration() }}
     */
    public function formattedDuration(): string
    {
        $hours = intdiv($this->duration, 60);
        $minutes = $this->duration % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}m";
        }
        if ($hours > 0) {
            return "{$hours}h";
        }
        return "{$minutes}m";
    }
}
