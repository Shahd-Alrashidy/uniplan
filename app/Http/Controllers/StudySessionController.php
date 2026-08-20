<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudySessionRequest;
use App\Models\Subject;
use App\Models\StudySession;
use DateTime;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudySessionController extends Controller
{
    public function index(): View
    {
        $sessions = StudySession::query()
            ->where('user_id', auth()->id())
            ->with('subject')
            ->orderByDesc('start_time')
            ->get();

        $subjects = Subject::where('user_id', auth()->id())->orderBy('name')->get();

        // Sum of ALL this user's session durations, in minutes -
        // used for the focus-ring total on this page (and later
        // reused on the dashboard/progress pages).
        $totalMinutes = $sessions->sum('duration');

        return view('study-sessions.index', compact('sessions', 'subjects', 'totalMinutes'));
    }

    public function store(StudySessionRequest $request): RedirectResponse
    {
        $subjectId = (int) $request->input('subject_id');
        $this->authorizeSubjectOwnership($subjectId);

        $startInput = $request->input('start_time');
        $endInput   = $request->input('end_time');

        // Using plain PHP DateTime::diff() here instead of Carbon's
        // diffInMinutes() - DateTime::diff() always returns the
        // UNSIGNED magnitude of the difference (via ->days, ->h, ->i),
        // with a separate ->invert flag telling you the direction.
        // This avoids relying on which way round diffInMinutes()
        // expects its arguments, which behaves differently depending
        // on library defaults - that mismatch was the exact bug that
        // caused every session to save with duration = 0.
        $start = new DateTime($startInput);
        $end   = new DateTime($endInput);
        $diff  = $start->diff($end);

        $durationMinutes = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;

        StudySession::create([
            'user_id'    => auth()->id(),
            'subject_id' => $subjectId,
            'start_time' => $startInput,
            'end_time'   => $endInput,
            'duration'   => $durationMinutes,
        ]);

        return redirect()->route('study-sessions.index')->with('success', 'Study session logged.');
    }

    public function destroy(StudySession $study_session): RedirectResponse
    {
        abort_if($study_session->user_id !== auth()->id(), 403);

        $study_session->delete();

        return redirect()->route('study-sessions.index')->with('success', 'Study session deleted.');
    }

    private function authorizeSubjectOwnership(int $subjectId): void
    {
        $owned = Subject::where('id', $subjectId)->where('user_id', auth()->id())->exists();
        abort_if(!$owned, 403);
    }
}
