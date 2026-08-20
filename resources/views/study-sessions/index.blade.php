@extends('layouts.uniplan')

@section('title', 'Study Sessions — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Study Sessions</h1>
    <div class="subtitle">Log your focused study time and watch it add up.</div>
  </div>
</div>


<div class="card-grid grid-2">
  <div class="card">
    <div class="section-title"><h2>Log a session</h2></div>

    @if ($errors->any())
      <div class="alert alert-error">
        <ul style="padding-left:18px;margin:0;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if ($subjects->isEmpty())
      <p style="color:var(--ink-soft);font-size:0.9rem;">
        You need a subject first - <a href="{{ route('subjects.create') }}" style="color:var(--ink);font-weight:600;">add one</a> before logging a session.
      </p>
    @else
      <form action="{{ route('study-sessions.store') }}" method="POST">
        @csrf
        <div class="field">
          <label for="subject_id">Subject</label>
          <select id="subject_id" name="subject_id" required>
            <option value="">Choose a subject...</option>
            @foreach ($subjects as $subject)
              <option value="{{ $subject->id }}" {{ (int) old('subject_id') === $subject->id ? 'selected' : '' }}>
                {{ $subject->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="start_time">Start time</label>
            <input type="datetime-local" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
          </div>
          <div class="field">
            <label for="end_time">End time</label>
            <input type="datetime-local" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
          </div>
        </div>
        <div class="hint" style="margin-bottom:16px;">Duration is calculated automatically from start and end time.</div>
        <button type="submit" class="btn btn-primary btn-block">Save session</button>
      </form>
    @endif
  </div>

  <div class="card" style="background:var(--ink);color:#fff;border:none;display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <div class="focus-ring-wrap">
      <svg width="160" height="160" viewBox="0 0 160 160">
        <circle class="ring-track" cx="80" cy="80" r="70"></circle>
        <circle class="ring-progress" cx="80" cy="80" r="70"></circle>
      </svg>
      <div class="ring-center">
        @php
          // Same "Xh Ym" formatting as StudySession::formattedDuration(),
          // just done here directly since we're formatting a raw SUM
          // rather than one model instance.
          $totalHours = intdiv($totalMinutes, 60);
          $remainingMinutes = $totalMinutes % 60;
        @endphp
        <span class="num">{{ $totalHours }}h {{ $remainingMinutes }}m</span>
        <span class="label">total logged</span>
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-top:24px;">
  <div class="section-title"><h2>Recent sessions</h2></div>

  @if ($sessions->isEmpty())
    <div class="empty-state">
      <div class="icon">⏱</div>
      <h3>No study sessions yet</h3>
      <p>Log your first session above to start tracking your study hours.</p>
    </div>
  @else
    <div class="data-head" style="grid-template-columns: 2fr 1.5fr 1.5fr 1fr auto;">
      <span>Subject</span><span>Start</span><span>End</span><span>Duration</span><span></span>
    </div>
    @foreach ($sessions as $session)
      <div class="data-row" style="grid-template-columns: 2fr 1.5fr 1.5fr 1fr auto;">
        <span class="title">{{ $session->subject->name }}</span>
        <span class="mono">{{ $session->start_time->format('M j, g:i A') }}</span>
        <span class="mono">{{ $session->end_time->format('M j, g:i A') }}</span>
        <span class="mono">{{ $session->formattedDuration() }}</span>
        <span>
          <form action="{{ route('study-sessions.destroy', $session) }}" method="POST"
                onsubmit="return confirm('Delete this study session?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-sm">Delete</button>
          </form>
        </span>
      </div>
    @endforeach
  @endif
</div>
@endsection
