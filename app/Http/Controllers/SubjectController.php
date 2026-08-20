<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SubjectController
 * ------------------------------------------------------------
 * A Laravel "resource controller" - each method here maps to one
 * of the routes created by Route::resource('subjects', ...) in
 * routes/web.php:
 *
 *   GET    /subjects            -> index()
 *   GET    /subjects/create     -> create()
 *   POST   /subjects            -> store()
 *   GET    /subjects/{subject}  -> show()
 *   GET    /subjects/{subject}/edit -> edit()
 *   PUT    /subjects/{subject}  -> update()
 *   DELETE /subjects/{subject}  -> destroy()
 *
 * This is the exact same CRUD we hand-wrote across 5 separate
 * files in Phase 2 (subjects.php, subject_form.php, subject_save.php,
 * subject_delete.php) - Eloquent + route model binding just makes
 * it far less repetitive.
 * ------------------------------------------------------------
 */
class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        // Eloquent query builder - same WHERE/LIKE idea as the raw
        // SQL search in Phase 2, but chainable and readable.
        $subjects = Subject::query()
            ->where('user_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return view('subjects.index', compact('subjects', 'search'));
    }

    public function create(): View
    {
        // An empty Subject instance so create.blade.php can share
        // the same _form.blade.php partial as edit.blade.php
        // (both reference $subject->name, $subject->code, etc.)
        $subject = new Subject();

        return view('subjects.create', compact('subject'));
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        // user_id comes from the session (auth()->id()), NEVER from
        // the submitted form - exactly like Phase 2's subject_save.php.
        Subject::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject added.');
    }

    public function show(Subject $subject): View
    {
        $this->authorizeOwnership($subject);

        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject): View
    {
        $this->authorizeOwnership($subject);

        return view('subjects.edit', compact('subject'));
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $this->authorizeOwnership($subject);

        $subject->update($request->validated());

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $this->authorizeOwnership($subject);

        // ON DELETE CASCADE (set up back in Phase 0) automatically
        // removes this subject's tasks/study_sessions/notes too -
        // we don't have to delete them manually here.
        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject deleted.');
    }

    /**
     * Laravel's route model binding fetches a Subject by ID
     * regardless of WHO it belongs to - so we still need this
     * explicit ownership check, same purpose as the
     * "WHERE id = :id AND user_id = :uid" pattern from Phase 2.
     *
     * abort_if(..., 403) stops the request immediately with a
     * "403 Forbidden" page if this subject isn't the logged-in
     * user's.
     */
    private function authorizeOwnership(Subject $subject): void
    {
        abort_if($subject->user_id !== auth()->id(), 403);
    }
}
