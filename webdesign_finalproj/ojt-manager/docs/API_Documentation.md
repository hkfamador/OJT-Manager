# API Documentation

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

## Response format

```json
{ "success": true, "message": "Internship hours approved.", "data": { "time_log_id": 15, "status": "approved", "approved_hours": 8 } }
```
