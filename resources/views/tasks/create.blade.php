@extends('layouts.uniplan')

@section('title', 'Add Task — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('tasks.index') }}">Tasks</a> / Add
    </div>
    <h1>Add a new task</h1>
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
      <p>Tasks belong to a subject - <a href="{{ route('subjects.create') }}" style="color:var(--ink);font-weight:600;">add one</a> before creating a task.</p>
    </div>
  </div>
@else
  <div class="card" style="max-width:600px;">
    <form action="{{ route('tasks.store') }}" method="POST">
      @include('tasks._form')
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Add task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
@endif
@endsection
