@extends('layouts.uniplan')

@section('title', 'Notes — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Notes</h1>
    <div class="subtitle">Lecture content you've saved, per subject.</div>
  </div>
  <a href="{{ route('notes.create') }}" class="btn btn-accent">+ Add note</a>
</div>



@if ($notes->isEmpty())
  <div class="card">
    <div class="empty-state">
      <div class="icon">🧠</div>
      <h3>No notes yet</h3>
      <p>Save your first lecture note to start building a study library.</p>
    </div>
  </div>
@else
  <div class="card-grid grid-3">
    @foreach ($notes as $note)
      <div class="card">
        <div class="stat-label mono">{{ $note->subject->name }}</div>
        <h3 style="margin:8px 0 4px;">{{ $note->title }}</h3>
        <p style="color:var(--ink-soft);font-size:0.88rem;margin-bottom:14px;">
          {{ \Illuminate\Support\Str::limit($note->content, 90) }}
        </p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
          @if ($note->isSummarized())
            <span class="badge badge-completed">Summarized</span>
          @else
            <span class="badge badge-pending">Not summarized</span>
          @endif
          <span class="mono" style="font-size:0.78rem;color:var(--ink-soft);">{{ $note->created_at->format('M j') }}</span>
        </div>
        <div style="display:flex;gap:8px;">
          <a href="{{ route('notes.show', $note) }}" class="btn btn-ghost btn-sm">View</a>
          <form action="{{ route('notes.destroy', $note) }}" method="POST"
                onsubmit="return confirm('Delete this note? This cannot be undone.');" style="display:inline;">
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
