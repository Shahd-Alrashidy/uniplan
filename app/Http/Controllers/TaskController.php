<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Subject;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $search     = trim((string) $request->query('q', ''));
        $subjectId  = $request->query('subject_id', '');
        $priority   = $request->query('priority', '');
        $status     = $request->query('status', '');

        $tasks = Task::query()
            ->where('user_id', auth()->id())
            // eager-load the subject relationship so the view can show
            // $task->subject->name without firing an extra query PER row
            // (avoids the classic "N+1 query" problem)
            ->with('subject')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($subjectId !== '', fn ($q) => $q->where('subject_id', $subjectId))
            ->when($priority !== '', fn ($q) => $q->where('priority', $priority))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(status, 'pending', 'in_progress', 'completed')")
            ->orderBy('deadline')
            ->get();

        // Only the logged-in user's own subjects populate the filter
        // dropdown - same ownership scoping as everywhere else.
        $subjects = Subject::where('user_id', auth()->id())->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'subjects', 'search', 'subjectId', 'priority', 'status'));
    }

    public function create(): View
    {
        $task = new Task();
        $subjects = Subject::where('user_id', auth()->id())->orderBy('name')->get();

        return view('tasks.create', compact('task', 'subjects'));
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $this->authorizeSubjectOwnership((int) $request->input('subject_id'));

        Task::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task added.');
    }

    public function edit(Task $task): View
    {
        $this->authorizeTaskOwnership($task);

        $subjects = Subject::where('user_id', auth()->id())->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'subjects'));
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorizeTaskOwnership($task);
        $this->authorizeSubjectOwnership((int) $request->input('subject_id'));

        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTaskOwnership($task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    /**
     * Can this user act on this specific task?
     */
    private function authorizeTaskOwnership(Task $task): void
    {
        abort_if($task->user_id !== auth()->id(), 403);
    }

    /**
     * When creating/updating a task, make sure the chosen subject_id
     * actually belongs to the logged-in user - otherwise someone
     * could submit the form with a subject_id that isn't theirs
     * (the TaskRequest only checks the subject EXISTS, not who owns it).
     */
    private function authorizeSubjectOwnership(int $subjectId): void
    {
        $owned = Subject::where('id', $subjectId)->where('user_id', auth()->id())->exists();
        abort_if(!$owned, 403);
    }
}
