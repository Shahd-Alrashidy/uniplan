<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * SubjectRequest
 * ------------------------------------------------------------
 * Used by both SubjectController::store() and ::update() - the
 * validation rules are identical for creating vs editing a
 * subject, so one Form Request class covers both.
 *
 * This is the Laravel equivalent of the manual validation array
 * we hand-wrote in Phase 2's subject_save.php - same rules,
 * now declared once and reused automatically by the framework.
 * ------------------------------------------------------------
 */
class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The 'auth' middleware on the route already guarantees
        // the user is logged in. Per-subject OWNERSHIP (can this
        // user edit THIS subject?) is checked separately in the
        // controller, since that needs the specific subject, not
        // just "are you logged in".
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:150'],
            'code'        => ['nullable', 'string', 'max:30'],
            'instructor'  => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'exam_date'   => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a subject name.',
            'name.max'      => 'Subject name must be 150 characters or fewer.',
        ];
    }
}
