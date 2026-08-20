@extends('layouts.uniplan')

@section('title', $note->title . ' — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('notes.index') }}">Notes</a> / {{ $note->subject->name }}
    </div>
    <h1>{{ $note->title }}</h1>
    <div class="subtitle">{{ $note->subject->name }} · <span class="mono">{{ $note->created_at->format('M j, Y') }}</span></div>
  </div>
  <form action="{{ route('notes.destroy', $note) }}" method="POST"
        onsubmit="return confirm('Delete this note? This cannot be undone.');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete</button>
  </form>
</div>




<div class="card-grid grid-2">
  <div class="card">
    <div class="section-title"><h2>Original content</h2></div>
    <p style="color:var(--ink-soft);white-space:pre-wrap;">{{ $note->content }}</p>
  </div>

  <div class="card">
    <div class="section-title"><h2>AI Summary</h2></div>

    @if ($note->isSummarized())
      @php $summary = $note->summaryData(); @endphp

      @if ($summary)
        {{-- This is the same 4-section layout (Short Summary, Key
             Concepts, Important Points, Key Terms) from the Phase 1
             landing page mockup - now showing a REAL AI response
             instead of hardcoded example text. --}}
        <div class="ai-output-mock" style="background:var(--slate-bg);border-color:var(--line);color:var(--ink);">
          <span class="tag" style="color:var(--sage);">SHORT SUMMARY</span>
          <p style="margin-bottom:16px;">{{ $summary['short_summary'] }}</p>

          @if (!empty($summary['key_concepts']))
            <span class="tag" style="color:var(--sage);">KEY CONCEPTS</span>
            <p style="margin-bottom:16px;">{{ implode(' · ', $summary['key_concepts']) }}</p>
          @endif

          @if (!empty($summary['important_points']))
            <span class="tag" style="color:var(--sage);">IMPORTANT POINTS</span>
            <ul style="margin:0 0 16px 18px;padding:0;">
              @foreach ($summary['important_points'] as $point)
                <li style="margin-bottom:4px;">{{ $point }}</li>
              @endforeach
            </ul>
          @endif

          @if (!empty($summary['key_terms']))
            <span class="tag" style="color:var(--sage);">KEY TERMS</span>
            <p>{{ implode(' · ', $summary['key_terms']) }}</p>
          @endif
        </div>

        <form action="{{ route('notes.summarize', $note) }}" method="POST" style="margin-top:14px;"
              onsubmit="return confirm('Re-generate the summary? This replaces the current one.');">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">Re-summarize</button>
        </form>
      @endif
    @else
      <div class="empty-state" style="padding:30px 10px;">
        <div class="icon">🧠</div>
        <h3>Not summarized yet</h3>
        <p>Turn this content into a short summary, key concepts, and key terms.</p>

        {{-- This form has its own small inline <script> at the bottom
             of this page handling the loading state - it does NOT
             rely on public/js/uniplan.js, so there's no risk of it
             colliding with a same-named form on a different page. --}}
        <form action="{{ route('notes.summarize', $note) }}" method="POST" id="ai-summarizer-submit-form">
          @csrf
          <button type="submit" class="btn btn-accent" id="ai-summarize-btn">✨ Summarize with AI</button>
        </form>
      </div>
    @endif
  </div>
</div>

<script>
  // Small progressive-enhancement script: give the Summarize button
  // a loading state and disable it on submit, so a student can't
  // double-click and accidentally fire two AI requests for the same
  // note while waiting for the (few-second) response.
  document.getElementById('ai-summarizer-submit-form')?.addEventListener('submit', function () {
    const btn = document.getElementById('ai-summarize-btn');
    btn.disabled = true;
    btn.textContent = 'Summarizing…';
  });
</script>
@endsection
