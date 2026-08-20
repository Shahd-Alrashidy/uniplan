/**
 * public/js/progress.js
 * ------------------------------------------------------------
 * Loaded only on the Progress page (see the <script> tag at the
 * bottom of resources/views/progress/index.blade.php).
 *
 * This is real use of the fetch() + async/await pattern from your
 * JS Day3-5 lectures: request JSON from the server, wait for it,
 * then use it to draw 3 Chart.js charts into the empty <canvas>
 * elements already sitting in the page.
 * ------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', () => {
  loadProgressData();
});

/**
 * Reads a color straight out of style.css's CSS variables, so the
 * charts automatically match the site's palette (wine/navy/plum)
 * without duplicating hex codes here.
 */
function cssVar(name) {
  return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
}

async function loadProgressData() {
  try {
    const response = await fetch('/progress/data');

    if (!response.ok) {
      // A non-200 response (e.g. session expired -> redirected to
      // login and returned HTML instead of JSON) - fail quietly
      // rather than throwing a confusing JS error in the console.
      console.error('Could not load progress data:', response.status);
      return;
    }

    const data = await response.json();

    renderTaskStatusChart(data.taskStatusBreakdown);
    renderHoursBySubjectChart(data.studyHoursBySubject);
    renderWeeklyHoursChart(data.weeklyStudyHours);
  } catch (error) {
    console.error('Error loading progress data:', error);
  }
}

/**
 * Doughnut chart: how many tasks are pending / in progress / completed.
 */
function renderTaskStatusChart(breakdown) {
  const canvas = document.getElementById('taskStatusChart');
  if (!canvas) return;

  new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'In progress', 'Completed'],
      datasets: [{
        data: [breakdown.pending, breakdown.in_progress, breakdown.completed],
        backgroundColor: [cssVar('--ink-soft'), cssVar('--accent'), cssVar('--sage')],
        borderWidth: 0,
      }],
    },
    options: {
      plugins: { legend: { position: 'bottom' } },
    },
  });
}

/**
 * Horizontal bar chart: total study hours per subject.
 */
function renderHoursBySubjectChart(rows) {
  const canvas = document.getElementById('hoursBySubjectChart');
  if (!canvas) return;

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: rows.map(row => row.subject),
      datasets: [{
        label: 'Hours studied',
        data: rows.map(row => row.hours),
        backgroundColor: cssVar('--accent'),
        borderRadius: 6,
      }],
    },
    options: {
      indexAxis: 'y', // horizontal bars - reads better with subject names as labels
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true } },
    },
  });
}

/**
 * Bar chart: study hours for each day of the current week (Mon-Sun).
 */
function renderWeeklyHoursChart(days) {
  const canvas = document.getElementById('weeklyHoursChart');
  if (!canvas) return;

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: days.map(d => d.day),
      datasets: [{
        label: 'Hours studied',
        data: days.map(d => d.hours),
        backgroundColor: cssVar('--sage'),
        borderRadius: 6,
      }],
    },
    options: {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } },
    },
  });
}
