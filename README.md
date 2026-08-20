# UniPlan — AI-Powered Student Study Planner

UniPlan is a full-stack web application built for university students to organize subjects, manage academic tasks, track study sessions, and turn lecture content into concise study notes using a real Generative AI integration.

Built as a summer training capstone project, applying HTML/CSS, native PHP, and Laravel/MySQL/JavaScript in progressive phases — from raw database design through a production-style Laravel application with authentication, full CRUD, data visualization, and an AI-powered feature.

## Features

- **Authentication** — Secure registration, login, and logout (Laravel Breeze)
- **Dashboard** — Live overview of subjects, open tasks, weekly study hours, and upcoming deadlines
- **Subjects** — Full CRUD with search, exam dates, and instructor info
- **Tasks** — Assignments with deadlines, priority (`low`/`medium`/`high`), and status (`pending`/`in_progress`/`completed`), with filtering and search
- **Study Sessions** — Log study time per subject with automatically calculated duration
- **AI Notes Summarizer** — Paste lecture content and get a structured AI-generated summary (short summary, key concepts, important points, key terms) via the Google Gemini API
- **Progress Tracking** — Interactive charts (Chart.js) for task completion and study hours, fed by a JSON endpoint
- **Responsive design** — Mobile-friendly layout with a slide-in navigation menu

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript (vanilla, `fetch()`), Chart.js |
| Backend | PHP 8 + Laravel 12 |
| Database | MySQL, accessed via Laravel Eloquent ORM |
| Authentication | Laravel Breeze |
| AI | Google Gemini API (`gemini-3.6-flash`) |
| Environment | XAMPP (Apache + MySQL + PHP) |

## Database Schema

Five related tables, each scoped to the logged-in user:

```
users
  └─< subjects (user_id)
        └─< tasks           (user_id, subject_id)
        └─< study_sessions  (user_id, subject_id)
        └─< notes           (user_id, subject_id)
```

All foreign keys cascade on delete — removing a subject removes its related tasks, study sessions, and notes automatically.

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (PHP 8.2+, MySQL)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) (for compiling front-end assets)
- A free [Google Gemini API key](https://aistudio.google.com/apikey) (no credit card required)

### Installation

1. **Clone the repository** into your XAMPP `htdocs` folder:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Shahd-Alrashidy/uniplan.git uniplan-laravel
   cd uniplan-laravel
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Copy the environment file and generate an app key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Configure `.env`** — set your database and AI API key:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sm_uniplan
   DB_USERNAME=root
   DB_PASSWORD=

   GEMINI_API_KEY=your_free_gemini_api_key_here
   GEMINI_MODEL=gemini-3.6-flash
   ```

5. **Create the database** in phpMyAdmin (name it `sm_uniplan`), then run migrations:
   ```bash
   php artisan migrate
   ```

6. **Install and build front-end assets:**
   ```bash
   npm install
   npm run build
   ```

7. **Start the server:**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000`, register an account, and you're in.

## Project Structure Highlights

```
app/
  Http/Controllers/     — SubjectController, TaskController, StudySessionController,
                           NoteController, ProgressController, DashboardController
  Http/Requests/         — Form Request validation classes for each module
  Models/                — Subject, Task, StudySession, Note (with Eloquent relationships)
  Services/AIService.php — The single place the app talks to the Gemini API

resources/views/
  layouts/uniplan.blade.php — Shared sidebar layout used by every authenticated page
  subjects/, tasks/, study-sessions/, notes/, progress/ — Feature views

public/
  css/uniplan.css — Design system (palette, components, responsive rules)
  js/uniplan.js   — Mobile nav toggle, double-submit guard
  js/progress.js  — Fetches /progress/data and renders Chart.js charts

routes/web.php — All routes, grouped behind the 'auth' middleware
database/migrations/ — Schema definitions for all 5 tables
```

## Security

- Passwords hashed with bcrypt (Laravel's default)
- CSRF protection on every form
- Every query scoped to the logged-in user — no cross-user data access
- Server-side validation via Laravel Form Requests on every module
- AI API key stored only in `.env`, never committed to version control
- AI summarization endpoint rate-limited (5 requests/minute) to prevent abuse

## AI Feature Notes

The AI Notes Summarizer sends lecture content to Google's Gemini API with a prompt engineered specifically for academic summarization, using a JSON response schema to reliably get back structured data (short summary, key concepts, important points, key terms) rather than free-form text. The response is validated before being saved — if the AI service fails or returns something unexpected, the student sees a clear error message instead of broken data being stored.

## Course Context

Built as the capstone project for a summer full-stack training program, progressing through: database design → native PHP (procedural, then OOP) → Laravel → JavaScript/data visualization → Generative AI integration.
