<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudySessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'start_time' => ['required', 'date'],
            // 'after:start_time' rejects an end_time that's before (or
            // equal to) start_time right here in validation - no need
            // to check that manually in the controller.
            'end_time'   => ['required', 'date', 'after:start_time'],
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.required' => 'Please choose a subject for this session.',
            'end_time.after'      => 'End time must be after the start time.',
        ];
    }
}
