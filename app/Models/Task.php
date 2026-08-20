<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'title',
        'description',
        'deadline',
        'priority',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * A task belongs to the student who created it...
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ...AND belongs to one subject. This is the "many" side of
     * BOTH the User -> Tasks and Subject -> Tasks relationships
     * from the Phase 0 ERD - a task has two foreign keys.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Small helper used in Blade views to color-code overdue tasks,
     * e.g. <span class="badge @if($task->isOverdue()) badge-overdue @endif">
     * A task counts as overdue if it has a deadline in the past AND
     * isn't already marked completed.
     */
    public function isOverdue(): bool
    {
        return $this->deadline !== null
            && $this->deadline->isPast()
            && $this->status !== 'completed';
    }
}
