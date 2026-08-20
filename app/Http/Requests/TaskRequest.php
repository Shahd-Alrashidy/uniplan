<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'deadline'    => ['nullable', 'date'],
            'priority'    => ['required', Rule::in(['low', 'medium', 'high'])],
            'status'      => ['required', Rule::in(['pending', 'in_progress', 'completed'])],

            // 'exists:subjects,id' checks the subject actually exists in
            // the database - but NOT that it belongs to this user. That
            // ownership check happens separately in the controller,
            // the same two-layer pattern used for editing a task itself.
            'subject_id'  => ['required', 'integer', 'exists:subjects,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Please enter a task title.',
            'subject_id.required' => 'Please choose a subject for this task.',
            'subject_id.exists'   => 'That subject could not be found.',
        ];
    }
}
