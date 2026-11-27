# Database Schema

`database_seed.sql` is the source of truth for tables and columns.

| Table | Main developer | Links to |
|---|---|---|
| users | Both | |
| student_profiles | P1 | users |
| advisor_profiles | P2 | users |
| internship_placements | Both | student_profiles, advisor_profiles |
| time_logs | P1 | internship_placements |
| hour_approvals | P2 | time_logs, advisor_profiles |
| daily_logs | P1 | internship_placements |
| weekly_reports | P1 | internship_placements |
| milestones | Both | advisor_profiles |
| milestone_submissions | P1 | milestones, internship_placements |
| evaluations | P2 | milestone_submissions, advisor_profiles |

## Status values

| Record | Values |
|---|---|
| Time log | pending (no approval row), approved, rejected |
| Daily log | submitted, reviewed, revision_required |
| Weekly report | submitted, reviewed, revision_required |
| Milestone submission | submitted, graded, revision_required |
