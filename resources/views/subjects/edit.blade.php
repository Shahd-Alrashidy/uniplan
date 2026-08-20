@extends('layouts.uniplan')

@section('title', 'Edit Subject — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <div class="mono" style="color:var(--ink-soft);font-size:0.85rem;margin-bottom:4px;">
      <a href="{{ route('subjects.index') }}">Subjects</a> / Edit
    </div>
    <h1>Edit subject</h1>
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
  <form action="{{ route('subjects.update', $subject) }}" method="POST">
    {{-- PUT is spoofed the same way DELETE was in index.blade.php --}}
    @method('PUT')
    @include('subjects._form')
    <div style="display:flex;gap:10px;">
      <button type="submit" class="btn btn-primary">Save changes</button>
      <a href="{{ route('subjects.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection
