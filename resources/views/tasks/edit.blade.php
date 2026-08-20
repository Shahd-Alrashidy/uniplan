@extends('layouts.uniplan')

@section('title', 'Edit Task — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('tasks.index') }}">Tasks</a> / Edit
    </div>
    <h1>Edit task</h1>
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

<div class="card" style="max-width:600px;">
  <form action="{{ route('tasks.update', $task) }}" method="POST">
    @method('PUT')
    @include('tasks._form')
    <div style="display:flex;gap:10px;justify-content:space-between;">
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </div>
  </form>

  {{-- Delete lives as its own small form outside the edit form above -
       nesting a <form> inside another <form> isn't valid HTML, so
       this has to be a separate form even though it's visually
       right next to the save/cancel buttons. --}}
  <form action="{{ route('tasks.destroy', $task) }}" method="POST"
        onsubmit="return confirm('Delete this task? This cannot be undone.');"
        style="margin-top:14px;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">Delete this task</button>
  </form>
</div>
@endsection
