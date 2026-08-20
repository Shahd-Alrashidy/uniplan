@extends('layouts.uniplan')

@section('title', 'Add Note — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('notes.index') }}">Notes</a> / Add
    </div>
    <h1>Save a lecture note</h1>
  </div>
</div>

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
  <div class="card">
    <div class="empty-state">
      <div class="icon">📚</div>
      <h3>You need a subject first</h3>
      <p>Notes belong to a subject - <a href="{{ route('subjects.create') }}" style="color:var(--ink);font-weight:600;">add one</a> before saving a note.</p>
    </div>
  </div>
@else
  <div class="card" style="max-width:640px;">
    <form action="{{ route('notes.store') }}" method="POST">
      @csrf
      <div class="field">
        <label for="subject_id">Subject *</label>
        <select id="subject_id" name="subject_id" required>
          <option value="">Choose a subject...</option>
          @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" {{ (int) old('subject_id') === $subject->id ? 'selected' : '' }}>
              {{ $subject->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" placeholder="e.g. Normalization Lecture"
               value="{{ old('title') }}" required maxlength="150">
      </div>

      <div class="field">
        <label for="content">Content *</label>
        <textarea id="content" name="content" rows="10"
                  placeholder="Paste or type the lecture content here...">{{ old('content') }}</textarea>
        <div class="hint">This is saved as-is for now. In Phase 7, an "AI Notes Summarizer" button will send this to an AI service and generate a structured summary automatically.</div>
      </div>

      <button type="submit" class="btn btn-primary">Save note</button>
      <a href="{{ route('notes.index') }}" class="btn btn-ghost">Cancel</a>
    </form>
  </div>
@endif
@endsection
