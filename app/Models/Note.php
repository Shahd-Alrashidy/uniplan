<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'title',
        'content',
        'summary',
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
     * True once Phase 7's AI Notes Summarizer has actually filled
     * in the summary column. Used in Blade views to show either a
     * "Summarized" badge or a "Not summarized yet" prompt.
     */
    public function isSummarized(): bool
    {
        return !empty($this->summary);
    }

    /**
     * The summary column stores a JSON string like
     * {"short_summary":"...","key_concepts":[...],...} - this
     * decodes it back into a PHP array for the Blade view to loop
     * over. Returns null if there's no summary yet, or if the
     * stored value somehow isn't valid JSON (defensive - shouldn't
     * happen since AIService validates the shape before saving).
     */
    public function summaryData(): ?array
    {
        if (!$this->summary) {
            return null;
        }

        $decoded = json_decode($this->summary, true);

        return is_array($decoded) ? $decoded : null;
    }
}
