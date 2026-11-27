# OJT Manager

Automated Internship & Capstone Tracking System (ICT 07, Option C).
Object-oriented PHP 8 MVC, MySQL, Bootstrap 5, vanilla JavaScript.

## What is in this base

| Ready | Still to build |
|---|---|
| Landing page, shared layout and navigation | Login, registration, logout (Person 1 leads) |
| Router, `.env` loader, PDO connection | Student features (Person 1) |
| CSRF check, role middleware, fetch helper | Advisor features (Person 2) |
| Database schema and sample data | Chart.js, file uploads, tests |

## Setup (each member)

Requirements: Git, PHP 8.1 or newer and MySQL (XAMPP has both).

1. Clone the repository. Keep it **outside** `htdocs`, so Apache cannot expose `.env`.
2. Switch to the shared branch: `git checkout develop`
3. Copy `.env.example` to `.env` (Windows: `copy .env.example .env`).
4. Start MySQL in XAMPP. In phpMyAdmin, use **Import** and choose `database_seed.sql`.
5. From the project folder, run:

       php -S localhost:8000 backend/index.php

   On Windows, if `php` is not found: `C:\xampp\php\php.exe -S localhost:8000 backend/index.php`
6. Open http://localhost:8000

Bootstrap loads from a CDN, so you need an internet connection.

## Sample credentials (development only)

| Role | Email | Password |
|---|---|---|
| Student | student@example.com | ChangeMe123! |
| Advisor | advisor@example.com | ChangeMe123! |

Login is not built yet, so these cannot be used until it is. Dashboards redirect to `/login` until then.
Build and merge login **first** so both members can open their pages.

## Who edits what

| Area | Person 1 (student) | Person 2 (advisor) |
|---|---|---|
| Routes | `backend/config/routes/student.php` | `backend/config/routes/advisor.php` |
| Controllers | `Student*`, `TimeLog*`, `Auth*` | `Advisor*`, `HourApproval*` |
| Templates | `templates/student/`, `templates/auth/` | `templates/advisor/` |
| JavaScript | `static/js/student/` | `static/js/advisor/` |

Tell your partner before editing shared files: `routes/web.php`, `layouts/`, `core/`,
`app.css`, `static/js/shared/` and `database_seed.sql`.

Class file names must match class names exactly (for example `TimeLogController.php`).

To load a page script, add to the bottom of your template:
`<script type="module" src="/static/js/student/your-file.js"></script>`

## Daily Git workflow

    git checkout develop
    git pull origin develop
    git checkout -b feature/time-tracking

    # work, then save
    git status
    git add .
    git commit -m "Implement student clock-in"
    git push -u origin feature/time-tracking

On GitHub, open a Pull Request into `develop`. Your partner reviews and merges it.
Merge `develop` into `main` only when it is tested and stable.

To get your partner's merged work into your branch: `git pull origin develop`

## API

Planned endpoints. **None are implemented yet.** Add request fields and examples as you build each one.

| Method | Endpoint | Purpose | Owner |
|---|---|---|---|
| POST | `/api/auth/login` | Log in | P1 |
| POST | `/api/auth/logout` | Log out | P1 |
| POST | `/api/time-logs/clock-in` | Record clock-in | P1 |
| POST | `/api/time-logs/clock-out` | Record clock-out | P1 |
| GET | `/api/time-logs` | Own time logs | P1 |
| GET | `/api/advisor/time-logs` | Logs to review | P2 |
| PATCH | `/api/advisor/time-logs/{id}/review` | Approve or reject | P2 |
| POST | `/api/daily-logs` | Submit daily log | P1 |
| GET | `/api/daily-logs` | Own log history | P1 |
| GET | `/api/advisor/daily-logs` | Logs to review | P2 |
| PATCH | `/api/advisor/daily-logs/{id}/review` | Review log | P2 |
| POST | `/api/weekly-reports` | Upload PDF | P1 |
| GET | `/api/weekly-reports` | Own reports | P1 |
| GET | `/api/advisor/weekly-reports` | Submitted reports | P2 |
| PATCH | `/api/advisor/weekly-reports/{id}/review` | Review report | P2 |
| POST | `/api/advisor/milestones` | Create milestone | P2 |
| GET | `/api/milestones` | List milestones | P1 |
| POST | `/api/milestones/{id}/submissions` | Submit work | P1 |
| POST | `/api/milestone-submissions/{id}/evaluate` | Grade work | P2 |
| GET | `/api/advisor/students?risk=` | Supervised students, filtered | P2 |
| GET | `/api/student/progress` | Hours and progress | P1 |
| GET | `/api/advisor/chart-data` | JSON for Chart.js | P2 |

Every route except login requires authentication, a role check and an ownership check.
Send the CSRF token in the `X-CSRF-Token` header (`static/js/shared/api.js` does this).

### Response format

```json
{ "success": true, "message": "Internship hours approved.", "data": { "time_log_id": 15, "status": "approved", "approved_hours": 8 } }
```

See also [docs/API_Documentation.md](docs/API_Documentation.md) and
[docs/DATABASE_SCHEMA.md](docs/DATABASE_SCHEMA.md).
Add the ERD image and SRS to `docs/` before submission.
