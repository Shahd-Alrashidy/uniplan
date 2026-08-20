<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'title'      => ['required', 'string', 'max:150'],
            // A generous minimum so a one-line scrap doesn't get saved
            // as a "note" - matches the spirit of the AI Summarizer
            // page's "minimum 100 characters" hint, without being so
            // strict it blocks a short but legitimate quick note here
            // in the plain CRUD version (Phase 7 will apply the
            // stricter minimum specifically for AI summarization).
            'content'    => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.required' => 'Please choose a subject for this note.',
            'title.required'      => 'Please enter a title.',
            'content.required'    => 'Please enter some content for this note.',
            'content.min'         => 'Content should be at least 10 characters.',
        ];
    }
}
