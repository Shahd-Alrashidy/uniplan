<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Subject;
use App\Models\StudySession;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * DashboardController
 * ------------------------------------------------------------
 * Quick correction on where this fits: Breeze's default install
 * gives /dashboard a placeholder "You're logged in!" view with no
 * real data at all - we never touched it back in Phase 4. This is
 * the first time /dashboard actually pulls real numbers, now that
 * all 4 modules (Subjects, Tasks, Study Sessions, Notes) exist.
 * ------------------------------------------------------------
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();

        $subjectCount = Subject::where('user_id', $userId)->count();

        $openTaskCount = Task::where('user_id', $userId)
            ->where('status', '!=', 'completed')
            ->count();

        // "This week" = Monday through Sunday of the current week,
        // same idea as the Day3 MySQL lecture's date-range WHERE
        // clauses, just expressed through Eloquent instead of raw SQL.
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd   = Carbon::now()->endOfWeek();

        $studyMinutesThisWeek = StudySession::where('user_id', $userId)
            ->whereBetween('start_time', [$weekStart, $weekEnd])
            ->sum('duration');

        $notesSummarizedCount = Note::where('user_id', $userId)
            ->whereNotNull('summary')
            ->count();

        // The 5 nearest upcoming (not-yet-completed) deadlines across
        // ALL subjects - eager-load subject so the view doesn't fire
        // an extra query per row.
        $upcomingTasks = Task::where('user_id', $userId)
            ->where('status', '!=', 'completed')
            ->whereNotNull('deadline')
            ->with('subject')
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        // A handful of subjects to preview on the dashboard - the
        // full list lives on the Subjects page.
        $recentSubjects = Subject::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('dashboard', [
            'subjectCount'          => $subjectCount,
            'openTaskCount'         => $openTaskCount,
            'studyHoursThisWeek'    => round($studyMinutesThisWeek / 60, 1),
            'notesSummarizedCount'  => $notesSummarizedCount,
            'upcomingTasks'         => $upcomingTasks,
            'recentSubjects'        => $recentSubjects,
        ]);
    }
}
