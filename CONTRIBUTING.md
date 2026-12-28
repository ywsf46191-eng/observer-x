# Contributing to Observer X

This document defines how the four-developer team collaborates on Observer X during ISSE 4317. The goal is parallel work after a shared database baseline, with every change landing through GitHub branches and pull requests.

## Team layers

| Member | Student ID | Layer | Branch prefix | Owns |
| --- | --- | --- | --- | --- |
| حمزة محمد هاشم السباخي | 120257497 | Database & SQL | `feature/db-*` | ERD follow-through, migrations, models, seeders, uptime/latency SQL |
| يوسف احسان خضر الغول | 120252495 | Core Backend | `feature/backend-*` | Auth, workspaces, RBAC policies, monitors/channels CRUD, status-page data |
| عبدالكريم احمد عبدالكريم الزريعي | 120259593 | Monitoring Engine & Alerts | `feature/engine-*` | Scheduler, queue jobs, HTTP/SSL/keyword checks, incidents, alerts, demo server |
| رائد حسام محمد شحادة | 120251485 | Frontend UI/UX | `feature/ui-*` | Blade + Tailwind dashboard, Chart.js graphs, `/status/{slug}`, mobile UI |

## Branch model

| Branch | Lifetime | Rule |
| --- | --- | --- |
| `main` | Permanent | Instructor-facing stable history. Merge only from `develop` at graded milestones. |
| `develop` | Permanent | Daily integration branch. All feature pull requests target `develop`. |
| `feature/db-*` | Short-lived | Database and Eloquent work only. |
| `feature/backend-*` | Short-lived | Authentication, tenancy, policies, and CRUD only. |
| `feature/engine-*` | Short-lived | Scheduler, queues, checks, incidents, and alerts only. |
| `feature/ui-*` | Short-lived | Blade, Tailwind, Chart.js, and responsive UI only. |

Examples:

```text
feature/db-check-logs-indexes
feature/backend-workspace-policies
feature/engine-ssl-expiry-job
feature/ui-dashboard-kpis
```

Do not commit directly to `main`. Do not reuse a merged feature branch.

## 48-hour database-first rule

Member 01 delivers Laravel migrations and seeders that match [`database/schema.sql`](database/schema.sql) and [`docs/Observer-X-ERD.pdf`](docs/Observer-X-ERD.pdf) within the first **48 hours** of Week 1.

Until that baseline lands on `develop`:

1. Other members may scaffold Laravel, routes, and static Blade views.
2. No one invents alternate table names, column types, ENUM values, or pivot rules.
3. Schema changes after the baseline require a `feature/db-*` pull request reviewed by Member 01.

This rule is what allows Backend, Engine, and UI work to proceed in parallel without blocking on an unfinished data model.

## Daily workflow

1. Update local `develop`.
2. Create a feature branch from `develop`.
3. Keep commits small and scoped to one concern.
4. Push the branch and open a pull request into `develop`.
5. Request review from at least one teammate. Database changes also need Member 01.
6. Address review comments, then merge.
7. Delete the feature branch after merge.

```bash
git checkout develop
git pull origin develop
git checkout -b feature/backend-workspace-policies
# implement, commit, push
git push -u origin feature/backend-workspace-policies
```

## Commit message conventions

Use a short imperative subject line, optionally prefixed by layer:

```text
db: add composite index on check_logs (monitor_id, checked_at)
backend: enforce workspace isolation in monitor policies
engine: open incident and enqueue down alerts on failed check
ui: render 24h latency chart on the workspace dashboard
docs: update README roadmap after week 2 review
```

Guidelines:

- One logical change per commit.
- Mention the affected table, route, job, or view when it is not obvious.
- Do not commit `.env`, credentials, Telegram tokens, SMTP secrets, or `vendor/`.
- Do not mix unrelated UI, schema, and engine changes in the same commit.

## Pull request review expectations

Every pull request into `develop` should:

- Target `develop`, not `main`.
- Describe the requirement IDs it implements (`FR-*`, `NFR-*`, or `UC-*` from the SRS).
- Stay inside the author’s layer unless the change is a documented integration.
- Include screenshots for UI work and notes for schema or job behavior.
- Pass local checks relevant to the change (migrations, route smoke test, or queue job dry run).

Reviewers check:

- Tenant isolation: users never read or mutate another workspace’s data.
- ERD fidelity: columns, ENUMs, foreign keys, and indexes still match the approved schema.
- Authorization: Owner / Admin / Member permissions follow Laravel Policies.
- Background work: HTTP, SSL, and alert delivery stay on Queue Workers.
- UI: Corvane colors and status semantics stay consistent (Emerald Up, Amber Warning, Rose Down).

At least one approval is required before merge. The author does not approve their own pull request.

## Schema change protocol

1. Update the MySQL Workbench model if the ERD itself must change, and get team agreement first.
2. Update `database/schema.sql`.
3. Add a Laravel migration; do not rewrite old migrations that already ran on `develop`.
4. Note the change in the pull request so Backend, Engine, and UI can adapt.

## Secrets and local setup

- Copy `.env.example` to `.env` after the Laravel application is scaffolded.
- Keep Telegram bot tokens, SMTP credentials, and webhook secrets in `.env` only.
- Never paste secrets into issues, pull requests, screenshots, or Trello cards.
