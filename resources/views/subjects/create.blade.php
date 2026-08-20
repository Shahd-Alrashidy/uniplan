@extends('layouts.uniplan')

@section('title', 'Add Subject — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('subjects.index') }}">Subjects</a> / Add
    </div>
    <h1>Add a new subject</h1>
  </div>
</div>

{{-- $errors is a Laravel MessageBag automatically shared with every
     view when validation fails and redirects back - no need to pass
     it manually like we did with $_SESSION['subject_errors'] in Phase 2. --}}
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
  <form action="{{ route('subjects.store') }}" method="POST">
    @include('subjects._form')
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary">Add subject</button>
      <a href="{{ route('subjects.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection
