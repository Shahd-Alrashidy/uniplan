@extends('layouts.uniplan')

@section('title', 'Progress — UniPlan')

@section('content')
<div class="topbar">
  <div>
    <h1>Progress</h1>
    <div class="subtitle">Study hours and task completion, over time.</div>
  </div>
</div>

{{-- These 4 numbers are computed server-side in ProgressController@index -
     no need for JavaScript just to print a static number once. --}}
<div class="card-grid grid-4" style="margin-bottom:24px;">
  <div class="card stat-card">
    <div class="stat-label">Tasks Completed</div>
    <div class="stat-value">{{ $tasksCompleted }} / {{ $tasksTotal }}</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Completion Rate</div>
    <div class="stat-value">{{ $completionRate }}%</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Total Study Hours</div>
    <div class="stat-value">{{ $totalStudyHours }}h</div>
  </div>
  <div class="card stat-card">
    <div class="stat-label">Avg Session</div>
    <div class="stat-value">{{ $avgSessionMinutes }}m</div>
  </div>
</div>

<div class="card-grid grid-2">
  <div class="card">
    <div class="section-title"><h2>Study hours by subject</h2></div>
    {{-- This canvas starts empty - progress.js fetches /progress/data
         and draws the actual bars into it after the page loads. --}}
    <canvas id="hoursBySubjectChart" height="220"></canvas>
  </div>

  <div class="card">
    <div class="section-title"><h2>Task status breakdown</h2></div>
    <canvas id="taskStatusChart" height="220"></canvas>
  </div>
</div>

<div class="card" style="margin-top:24px;">
  <div class="section-title"><h2>Weekly study hours</h2></div>
  <canvas id="weeklyHoursChart" height="140"></canvas>
</div>

{{-- Chart.js from a CDN - a JS charting library, same category as
     the "JavaScript chart library" mentioned in the project's own
     technical spec (section 7, Technical Architecture). --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/progress.js') }}"></script>
@endsection
