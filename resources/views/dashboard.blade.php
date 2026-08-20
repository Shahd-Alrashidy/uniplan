@extends('layouts.uniplan')

@section('title', 'Dashboard — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Hello, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
    <div class="subtitle">Nice to have you back — here's how your semester's going.</div>
  </div>
  <div class="user-chip">
    @php
      $nameParts = explode(' ', auth()->user()->name);
      $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1] ?? '', 0, 1));
    @endphp
    <div class="avatar">{{ $initials }}</div>
    <span>{{ auth()->user()->name }}</span>
  </div>
</div>

{{-- The two colored "promo tile" quick actions - matches the
     reference's Consultation/Set target tiles, repointed at
     UniPlan's own most-used actions. --}}
<div class="card-grid grid-2" style="margin-bottom:24px;">
  <a href="{{ route('study-sessions.index') }}" class="promo-tile orange">
    <div class="tile-icon">⏱</div>
    <div class="tile-arrow">↗</div>
    <h3>Log a study session</h3>
    <p>Track your focused time and watch your weekly hours add up.</p>
  </a>
  <a href="{{ route('notes.index') }}" class="promo-tile pink">
    <div class="tile-icon">✨</div>
    <div class="tile-arrow">↗</div>
    <h3>Summarize with AI</h3>
    <p>Turn lecture notes into a short summary, key concepts, and key terms.</p>
  </a>
</div>

<div class="card-grid grid-4" style="margin-bottom:24px;">
  <div class="card stat-card">
    <div class="stat-label">Active Subjects</div>
    <div class="stat-value">{{ $subjectCount }}</div>
    <div class="stat-delta"><a href="{{ route('subjects.index') }}" style="color:inherit;">View subjects →</a></div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Open Tasks</div>
    <div class="stat-value">{{ $openTaskCount }}</div>
    <div class="stat-delta"><a href="{{ route('tasks.index') }}" style="color:inherit;">View tasks →</a></div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Study Hours (this week)</div>
    <div class="stat-value">{{ $studyHoursThisWeek }}h</div>
    <div class="stat-delta"><a href="{{ route('study-sessions.index') }}" style="color:inherit;">Log a session →</a></div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Notes Summarized</div>
    <div class="stat-value">{{ $notesSummarizedCount }}</div>
    <div class="stat-delta"><a href="{{ route('notes.index') }}" style="color:inherit;">View notes →</a></div>
  </div>
</div>

<div class="card-grid grid-2">
  <div class="card">
    <div class="section-title">
      <h2>Upcoming deadlines</h2>
      <a href="{{ route('tasks.index') }}" class="see-all">View all tasks →</a>
    </div>

    @if ($upcomingTasks->isEmpty())
      <div class="empty-state">
        <div class="icon">✅</div>
        <h3>Nothing due soon</h3>
        <p>Tasks with a deadline will show up here as they approach.</p>
      </div>
    @else
      <div class="data-head">
        <span>Task</span><span>Subject</span><span>Deadline</span><span>Priority</span><span></span>
      </div>
      @foreach ($upcomingTasks as $task)
        <div class="data-row">
          <span class="title">{{ $task->title }}</span>
          <span class="meta">{{ $task->subject->name }}</span>
          <span class="mono">{{ $task->deadline->format('M j') }}</span>
          <span><span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span></span>
          <span><span class="badge badge-{{ $task->status }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></span>
        </div>
      @endforeach
    @endif
  </div>

  {{-- Now uses --primary (violet) instead of the old --ink, matching
       the reference's occasional use of the brand color as a bold
       accent block, with the green focus ring popping against it. --}}
  <div class="card" style="background:var(--primary);color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;">
    <div class="focus-ring-wrap">
      <svg width="160" height="160" viewBox="0 0 160 160">
        <circle class="ring-track" cx="80" cy="80" r="70"></circle>
        <circle class="ring-progress" cx="80" cy="80" r="70"></circle>
      </svg>
      <div class="ring-center">
        <span class="num">{{ $studyHoursThisWeek }}h</span>
        <span class="label">this week</span>
      </div>
    </div>
    <a href="{{ route('study-sessions.index') }}" class="btn btn-accent btn-sm" style="margin-top:14px;">Log a session</a>
  </div>
</div>

<div class="card" style="margin-top:24px;">
  <div class="section-title">
    <h2>Your subjects</h2>
    <a href="{{ route('subjects.index') }}" class="see-all">View all subjects →</a>
  </div>

  @if ($recentSubjects->isEmpty())
    <div class="empty-state">
      <div class="icon">📚</div>
      <h3>No subjects yet</h3>
      <p>Add your first subject to start tracking your semester.</p>
      <a href="{{ route('subjects.create') }}" class="btn btn-accent btn-sm" style="margin-top:14px;">+ Add subject</a>
    </div>
  @else
    <div class="card-grid grid-3">
      @foreach ($recentSubjects as $subject)
        <div class="card" style="box-shadow:none;background:var(--surface-soft);">
          <div class="stat-label">{{ $subject->code }}</div>
          <h3 style="margin:6px 0;">{{ $subject->name }}</h3>
          <div class="meta" style="color:var(--ink-soft);font-size:0.85rem;">
            @if ($subject->exam_date)
              Exam · {{ $subject->exam_date->format('M j') }}
            @else
              No exam date set
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
