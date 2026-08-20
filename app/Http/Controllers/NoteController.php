<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Models\Subject;
use App\Services\AIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NoteController extends Controller
{
    /**
     * Laravel automatically creates and injects an AIService instance
     * here - "dependency injection". The controller doesn't need to
     * know HOW AIService talks to Gemini, just that it can call
     * ->summarize($text) and get structured data back.
     */
    public function __construct(private AIService $aiService)
    {
    }

    public function index(): View
    {
        $notes = Note::query()
            ->where('user_id', auth()->id())
            ->with('subject')
            ->orderByDesc('created_at')
            ->get();

        return view('notes.index', compact('notes'));
    }

    public function create(): View
    {
        $subjects = Subject::where('user_id', auth()->id())->orderBy('name')->get();

        return view('notes.create', compact('subjects'));
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        $subjectId = (int) $request->input('subject_id');
        $this->authorizeSubjectOwnership($subjectId);

        $note = Note::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
            // summary stays NULL here - Phase 7's AI Notes Summarizer
            // is the only thing that ever fills this column in.
        ]);

        return redirect()->route('notes.show', $note)->with('success', 'Note saved.');
    }

    public function show(Note $note): View
    {
        $this->authorizeNoteOwnership($note);

        return view('notes.show', compact('note'));
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorizeNoteOwnership($note);

        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted.');
    }

    /**
     * The AI Notes Summarizer feature itself. Matches the spec's AI
     * Flow exactly: Student -> Frontend (the button) -> Laravel
     * Controller (this method) -> AI Service -> Generative AI API
     * -> Validated Response -> MySQL -> Frontend (redirect back to
     * the note, now showing the summary).
     */
    public function summarize(Note $note): RedirectResponse
    {
        $this->authorizeNoteOwnership($note);

        // Validate the input BEFORE sending it to the AI service -
        // matches the spec's "The application validates the input
        // before sending it to the AI service" requirement.
        if (mb_strlen($note->content) < 100) {
            return redirect()
                ->route('notes.show', $note)
                ->with('error', 'This note is too short to summarize well. Notes should be at least 100 characters.');
        }

        try {
            $summaryData = $this->aiService->summarize($note->content);
        } catch (\RuntimeException $e) {
            // The AIService already logged the technical details -
            // here we just show the student a plain-language message
            // instead of letting a raw exception reach the browser.
            return redirect()
                ->route('notes.show', $note)
                ->with('error', $e->getMessage());
        }

        // Stored as JSON so notes/show.blade.php can render each
        // section (Short Summary, Key Concepts, etc.) separately,
        // matching the spec's structured output requirement.
        $note->update([
            'summary' => json_encode($summaryData),
        ]);

        return redirect()->route('notes.show', $note)->with('success', 'Summary generated.');
    }

    private function authorizeNoteOwnership(Note $note): void
    {
        abort_if($note->user_id !== auth()->id(), 403);
    }

    private function authorizeSubjectOwnership(int $subjectId): void
    {
        $owned = Subject::where('id', $subjectId)->where('user_id', auth()->id())->exists();
        abort_if(!$owned, 403);
    }
}
