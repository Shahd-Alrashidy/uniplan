@extends('layouts.uniplan')

@section('title', 'Tasks — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Tasks</h1>
    <div class="subtitle">Assignments and academic tasks across all subjects.</div>
  </div>
  <a href="{{ route('tasks.create') }}" class="btn btn-accent">+ Add task</a>
</div>



{{-- All 4 filters submit together as one GET request, e.g.
     /tasks?q=lab&subject_id=2&priority=high&status=pending --}}
<form class="toolbar" action="{{ route('tasks.index') }}" method="GET">
  <input type="search" name="q" placeholder="Search tasks..." value="{{ $search }}">

  <select name="subject_id" onchange="this.form.submit()">
    <option value="">All subjects</option>
    @foreach ($subjects as $subject)
      <option value="{{ $subject->id }}" {{ (string) $subjectId === (string) $subject->id ? 'selected' : '' }}>
        {{ $subject->name }}
      </option>
    @endforeach
  </select>

  <select name="priority" onchange="this.form.submit()">
    <option value="">All priorities</option>
    @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
      <option value="{{ $value }}" {{ $priority === $value ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
  </select>

  <select name="status" onchange="this.form.submit()">
    <option value="">All statuses</option>
    @foreach (['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed'] as $value => $label)
      <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
  </select>

  <button type="submit" class="btn btn-ghost btn-sm">Filter</button>
  @if ($search !== '' || $subjectId !== '' || $priority !== '' || $status !== '')
    <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">Clear</a>
  @endif

  <div class="spacer"></div>
  <span class="meta" style="color:var(--ink-soft);font-size:0.85rem;">
    {{ $tasks->count() }} task{{ $tasks->count() === 1 ? '' : 's' }}
  </span>
</form>

@if ($tasks->isEmpty())
  <div class="card">
    <div class="empty-state">
      <div class="icon">✅</div>
      <h3>No tasks match these filters</h3>
      <p>Try clearing a filter, or add your first task.</p>
    </div>
  </div>
@else
  <div class="card">
    <div class="data-head">
      <span>Task</span><span>Subject</span><span>Deadline</span><span>Priority</span><span>Status</span>
    </div>
    @foreach ($tasks as $task)
      <div class="data-row">
        <span>
          <a href="{{ route('tasks.edit', $task) }}" class="title" style="color:inherit;">{{ $task->title }}</a>
          @if ($task->description)
            <br><span class="meta">{{ \Illuminate\Support\Str::limit($task->description, 60) }}</span>
          @endif
        </span>
        <span class="meta">{{ $task->subject->name }}</span>
        <span class="mono">{{ $task->deadline ? $task->deadline->format('M j') : '—' }}</span>
        <span>
          {{-- badge-{priority} classes already exist in style.css from
               Phase 1 - they match these ENUM values exactly. --}}
          <span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
        </span>
        <span>
          <span class="badge badge-{{ $task->status }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
        </span>
      </div>
    @endforeach
  </div>
@endif
@endsection
