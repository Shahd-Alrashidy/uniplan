@extends('layouts.uniplan')

@section('title', $subject->name . ' — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('subjects.index') }}">Subjects</a> / {{ $subject->code ?: $subject->name }}
    </div>
    <h1>{{ $subject->name }}</h1>
    <div class="subtitle">
      {{ $subject->instructor ?: 'No instructor set' }}
      @if ($subject->exam_date)
        · Exam <span class="mono">{{ $subject->exam_date->format('M j, Y') }}</span>
      @endif
    </div>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-ghost">Edit subject</a>
    <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
          onsubmit="return confirm('Delete this subject? This cannot be undone.');">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger">Delete</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="section-title"><h2>Description</h2></div>
  <p style="color:var(--ink-soft);">{{ $subject->description ?: 'No description added yet.' }}</p>
</div>

{{-- Related tasks / study sessions / notes sections will be added
     here once those modules are built (next steps in Phase 5). --}}
<p style="color:var(--ink-soft);font-size:0.85rem;margin-top:20px;">
  Related tasks, study sessions, and notes will appear here once those modules are built.
</p>
@endsection
