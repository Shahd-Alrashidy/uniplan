@extends('layouts.uniplan')

@section('title', 'Subjects — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Subjects</h1>
    <div class="subtitle">Everything you're taking this semester.</div>
  </div>
  <a href="{{ route('subjects.create') }}" class="btn btn-accent">+ Add subject</a>
</div>

{{-- Flash message set by the controller after store/update/destroy,
     e.g. ->with('success', 'Subject added.') --}}


<form class="toolbar" action="{{ route('subjects.index') }}" method="GET">
  <input type="search" name="q" placeholder="Search subjects..." value="{{ $search }}">
  <button type="submit" class="btn btn-ghost btn-sm">Search</button>
  @if ($search !== '')
    <a href="{{ route('subjects.index') }}" class="btn btn-ghost btn-sm">Clear</a>
  @endif
  <div class="spacer"></div>
  <span class="meta" style="color:var(--ink-soft);font-size:0.85rem;">
    {{ $subjects->count() }} subject{{ $subjects->count() === 1 ? '' : 's' }}
  </span>
</form>

@if ($subjects->isEmpty())
  <div class="card">
    <div class="empty-state">
      <div class="icon">📚</div>
      <h3>{{ $search !== '' ? 'No subjects match your search' : 'No subjects yet' }}</h3>
      <p>{{ $search !== '' ? 'Try a different search term.' : 'Add your first subject to start tracking tasks and study sessions.' }}</p>
    </div>
  </div>
@else
  <div class="card-grid grid-3">
    @foreach ($subjects as $subject)
      <div class="card">
        <div class="stat-label mono">{{ $subject->code }}</div>
        <h3 style="margin:8px 0 4px;">{{ $subject->name }}</h3>
        <p style="color:var(--ink-soft);font-size:0.88rem;margin-bottom:14px;">
          {{ $subject->description }}
        </p>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.82rem;color:var(--ink-soft);margin-bottom:16px;">
          <span>{{ $subject->instructor ?: '—' }}</span>
          @if ($subject->exam_date)
            <span class="mono">Exam: {{ $subject->exam_date->format('M j') }}</span>
          @endif
        </div>
        <div style="display:flex;gap:8px;">
          <a href="{{ route('subjects.show', $subject) }}" class="btn btn-ghost btn-sm">View</a>
          <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-ghost btn-sm">Edit</a>

          {{-- Laravel doesn't let plain HTML forms send DELETE requests,
               so @method('DELETE') "spoofs" it via a hidden _method field -
               this is the framework's proper REST-ful way to delete,
               instead of Phase 2's plain GET link. --}}
          <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
                onsubmit="return confirm('Delete this subject? This cannot be undone.');"
                style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
