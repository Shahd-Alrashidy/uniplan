<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * ProgressController
 * ------------------------------------------------------------
 * Two actions sharing the same underlying queries:
 *   index() -> renders the Progress page, with the 4 top stat
 *              cards computed server-side (simple - no need for
 *              JS just to print a number).
 *   data()  -> returns JSON for the 3 Chart.js charts. This is
 *              fetched client-side by public/js/progress.js
 *              using fetch() + async/await - the JS Day3-5 skills
 *              from your course, applied for real here.
 *
 * This endpoint lives in routes/web.php (not routes/api.php) so it
 * reuses the same session-based 'auth' middleware as every other
 * page - no separate API token setup (like Sanctum) needed for
 * same-origin AJAX calls like this one.
 * ------------------------------------------------------------
 */
class ProgressController extends Controller
{
    public function index(): View
    {
        return view('progress.index', $this->totals());
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'taskStatusBreakdown' => $this->taskStatusBreakdown(),
            'studyHoursBySubject' => $this->studyHoursBySubject(),
            'weeklyStudyHours'    => $this->weeklyStudyHours(),
        ]);
    }

    /**
     * Top-of-page stat cards: completion rate, total hours, etc.
     */
    private function totals(): array
    {
        $userId = auth()->id();

        $tasksTotal     = Task::where('user_id', $userId)->count();
        $tasksCompleted = Task::where('user_id', $userId)->where('status', 'completed')->count();

        $sessions = StudySession::where('user_id', $userId)->get();
        $totalMinutes = $sessions->sum('duration');
        $sessionCount = $sessions->count();

        return [
            'tasksCompleted'    => $tasksCompleted,
            'tasksTotal'        => $tasksTotal,
            // avoid division by zero when there are no tasks yet
            'completionRate'    => $tasksTotal > 0 ? round(($tasksCompleted / $tasksTotal) * 100) : 0,
            'totalStudyHours'   => round($totalMinutes / 60, 1),
            'avgSessionMinutes' => $sessionCount > 0 ? round($totalMinutes / $sessionCount) : 0,
        ];
    }

    /**
     * How many tasks are pending / in_progress / completed -
     * feeds the doughnut chart.
     */
    private function taskStatusBreakdown(): array
    {
        $userId = auth()->id();

        // One query grouping by status, instead of 3 separate
        // ->where('status', X)->count() calls.
        $counts = Task::where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'pending'     => (int) ($counts['pending'] ?? 0),
            'in_progress' => (int) ($counts['in_progress'] ?? 0),
            'completed'   => (int) ($counts['completed'] ?? 0),
        ];
    }

    /**
     * Total study hours PER subject - feeds the horizontal bar chart.
     */
    private function studyHoursBySubject(): array
    {
        $userId = auth()->id();

        return StudySession::where('study_sessions.user_id', $userId)
            ->join('subjects', 'subjects.id', '=', 'study_sessions.subject_id')
            ->selectRaw('subjects.name as subject, SUM(study_sessions.duration) as minutes')
            ->groupBy('subjects.id', 'subjects.name')
            ->orderByDesc('minutes')
            ->get()
            ->map(fn ($row) => [
                'subject' => $row->subject,
                'hours'   => round($row->minutes / 60, 1),
            ])
            ->values()
            ->all();
    }

    /**
     * Study minutes for each day of the CURRENT week (Mon-Sun) -
     * feeds the weekly bar chart. Days with no sessions show 0,
     * not just missing from the array - important so the chart
     * always has all 7 bars in the right order.
     */
    private function weeklyStudyHours(): array
    {
        $userId = auth()->id();
        $weekStart = Carbon::now()->startOfWeek(); // Monday
        $weekEnd   = Carbon::now()->endOfWeek();    // Sunday

        $sessions = StudySession::where('user_id', $userId)
            ->whereBetween('start_time', [$weekStart, $weekEnd])
            ->get();

        // Group by day name using each session's start_time.
        $byDay = $sessions->groupBy(fn ($session) => $session->start_time->format('D')); // 'Mon', 'Tue', ...

        $dayLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        return collect($dayLabels)->map(function ($day) use ($byDay) {
            $minutes = $byDay->get($day, collect())->sum('duration');
            return [
                'day'   => $day,
                'hours' => round($minutes / 60, 1),
            ];
        })->all();
    }
}
