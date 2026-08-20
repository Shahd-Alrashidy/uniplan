<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'UniPlan')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
{{-- asset() builds the correct /css/uniplan.css URL regardless of
     where the app is hosted - same file we used in Phase 1/2,
     just served from Laravel's public/ folder now instead of htdocs directly. --}}
<link rel="stylesheet" href="{{ asset('css/uniplan.css') }}">
</head>
<body>
<div class="app-shell">
  {{-- Only visible below 980px (see style.css) - opens the sidebar
       as an overlay on mobile, where it's otherwise hidden entirely. --}}
  <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Open menu">☰</button>
  <div class="mobile-nav-backdrop" id="mobileNavBackdrop"></div>

  <div class="sidebar" id="sidebar">
    <div class="brand"><span class="ring-dot"></span> UniPlan</div>

    <div class="nav-group">
      <div class="nav-label">Overview</div>
      {{-- request()->routeIs('dashboard') returns true only on that
           route, so 'active' gets added automatically instead of us
           hardcoding it per-page like we did with plain HTML/PHP. --}}
      <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
        <span class="nav-icon">◧</span> Dashboard
      </a>
      <a href="{{ route('progress.index') }}" class="nav-link @if(request()->routeIs('progress.*')) active @endif">
        <span class="nav-icon">📈</span> Progress
      </a>
    </div>

    <div class="nav-group">
      <div class="nav-label">Academics</div>
      <a href="{{ route('subjects.index') }}" class="nav-link @if(request()->routeIs('subjects.*')) active @endif">
        <span class="nav-icon">📚</span> Subjects
      </a>
      <a href="{{ route('tasks.index') }}" class="nav-link @if(request()->routeIs('tasks.*')) active @endif">
        <span class="nav-icon">✅</span> Tasks
      </a>
      <a href="{{ route('study-sessions.index') }}" class="nav-link @if(request()->routeIs('study-sessions.*')) active @endif">
        <span class="nav-icon">⏱</span> Study Sessions
      </a>
      <a href="{{ route('notes.index') }}" class="nav-link @if(request()->routeIs('notes.*')) active @endif">
        <span class="nav-icon">🧠</span> AI Summarizer
      </a>
    </div>

    <div class="nav-group">
      <div class="nav-label">Account</div>
      <a href="{{ route('profile.edit') }}" class="nav-link @if(request()->routeIs('profile.edit')) active @endif">
        <span class="nav-icon">👤</span> Profile
      </a>
      {{-- Logout has to be a POST form in Laravel (Breeze sets this
           up by default) - a plain <a href> can't safely log someone
           out since GET requests can be triggered accidentally. --}}
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <a href="{{ route('logout') }}" class="nav-link"
           onclick="event.preventDefault(); this.closest('form').submit();">
          <span class="nav-icon">↩</span> Log out
        </a>
      </form>
    </div>
  </div>

  <main class="main">
    {{-- Centralized flash messages - every controller's
         ->with('success', '...') or ->with('error', '...') shows up
         here automatically, on every page, without each individual
         view needing its own @if(session('success')) block. --}}
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>
</div>
<script src="{{ asset('js/uniplan.js') }}"></script>
</body>
</html>
