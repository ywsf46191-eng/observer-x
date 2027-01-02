# Observer X

**Real-Time Uptime, Performance & SSL Monitoring SaaS Platform**

Observer X is a multi-tenant Laravel and MySQL platform that watches websites and APIs around the clock. It detects silent outages before customers report them, warns teams before SSL certificates expire, and publishes a public status page so incident communication stays transparent.

The monitoring loop runs through Laravel Scheduler and Queue Workers: HTTP/HTTPS probes measure availability and latency, optional keyword checks confirm the expected response body, and HTTPS targets record certificate expiry with a 14-day warning. Failed checks open incidents automatically, recovery closes them, and Telegram, Email, and Webhook channels deliver alerts with cooldown protection.

This repository is the **Initial Deliverable** for ISSE 4317. It freezes the approved IEEE 830 SRS, the MySQL Workbench ERD, the relational schema, and the Corvane UI mockups so the four-developer team can start parallel implementation.

---

## Course & Submission Information

| Item | Details |
| --- | --- |
| Course | Web Programming (Laravel) — ISSE 4317 |
| Instructor | Eng. Tamer Alyazory |
| Department | Engineering Department |
| Academic Term | First Semester 2026/2027 |
| Document Version | 1.0 (Initial Deliverable — IEEE 830) |
| Submission Date | 28/12/2026 |

---

## Team Members & Role Distribution

| # | Student Name | Student ID | Role / Specialty |
| --- | --- | --- | --- |
| 1 | حمزة محمد هاشم السباخي | 120257497 | Database & SQL (MySQL · Eloquent · Migrations) |
| 2 | يوسف احسان خضر الغول | 120252495 | Core Backend (Auth · Workspaces · Policies · CRUD) |
| 3 | عبدالكريم احمد عبدالكريم الزريعي | 120259593 | Monitoring Engine & Alerts (Scheduler · Queues) |
| 4 | رائد حسام محمد شحادة | 120251485 | Frontend UI/UX (Blade · Tailwind CSS · Chart.js) |

---

## Key Features

- **Uptime, latency, and SSL/keyword checks** — periodic HTTP probes, millisecond response tracking, keyword matching, and 14-day SSL expiry warnings.
- **Multi-channel alerts and automatic incidents** — Telegram, Email, and Webhook notifications with cooldown, plus incident open/recovery tracking.
- **Team workspaces and public status pages** — Owner / Admin / Member RBAC isolation and public `/status/{slug}` health pages.
- **Operations dashboard** — KPI cards, Chart.js latency graphs, monitor health, and a recent-alert feed.
- **Phase 2 reporting** — PDF/CSV uptime and incident exports, plus monitor latency comparison (Weeks 5–6).

Minimum check interval is 60 seconds. HTTP probes use a 10-second default timeout. 2xx/3xx responses are classified as Up; 4xx/5xx responses and timeouts are classified as Down.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Language / Runtime | PHP 8.3+ |
| Framework | Laravel 11 / 12 |
| Database | MySQL 8.0+ (InnoDB, UTF8MB4) |
| UI | Blade, Tailwind CSS, Chart.js |
| Background work | Laravel Scheduler & Queue Workers |
| Checks | Laravel HTTP Client, PHP OpenSSL |
| Alerts | Telegram Bot API, SMTP, HTTPS Webhooks |
| Design identity | Corvane palette — Indigo `#4F46E5`, Dark Navy `#09081A`, canvas `#F5F4FA` |

---

## Submission Artifacts

| Artifact | Path |
| --- | --- |
| IEEE 830 Software Requirements Specification | [docs/Observer-X-SRS.pdf](docs/Observer-X-SRS.pdf) |
| MySQL Workbench ERD (PDF) | [docs/Observer-X-ERD.pdf](docs/Observer-X-ERD.pdf) |
| MySQL 8.0+ schema | [database/schema.sql](database/schema.sql) |
| Collaboration workflow | [CONTRIBUTING.md](CONTRIBUTING.md) |

---

## Visual Previews

### Entity-Relationship Diagram

Eight relational tables covering accounts, workspaces, RBAC, monitors, check history, incidents, alert channels, and alert delivery.

![Observer X MySQL Workbench ERD](docs/images/erd.png)

UI implementation is scheduled for Weeks 2–4; conceptual Dashboard and Public Status Page mockups are in the SRS.

---

## Database Overview

The approved ERD defines **8 tables**. Import [`database/schema.sql`](database/schema.sql) on MySQL 8.0+ to create the `observer_x` database.

| Table | Purpose | Key columns |
| --- | --- | --- |
| `users` | User accounts | `id` (PK), `name`, `email` (unique), `email_verified_at`, `password`, `remember_token`, timestamps |
| `workspaces` | Isolated teams and status-page slugs | `id` (PK), `owner_id` (FK → `users`; identifies the workspace Owner), `name`, `slug` (unique), `is_public`, timestamps |
| `user_workspace` | RBAC pivot | `id` (PK), `workspace_id` (FK), `user_id` (FK), `role` (`admin` \| `member`, default `member`), timestamps; unique (`workspace_id`, `user_id`) |
| `monitors` | Monitored HTTP/HTTPS targets | `id` (PK), `workspace_id` (FK), `name`, `url`, `interval_sec`, `keyword`, `status` (`pending` \| `up` \| `down`), `is_active`, `ssl_expires_at`, `last_checked_at`, timestamps |
| `check_logs` | Check history | `id` (PK), `monitor_id` (FK), `status_code`, `response_time_ms`, `is_up`, `error_message`, `checked_at`; index (`monitor_id`, `checked_at`) |
| `incidents` | Outage records | `id` (PK), `monitor_id` (FK), `started_at`, `resolved_at`, `duration_sec`, `cause`, timestamps |
| `alert_channels` | Alert destinations | `id` (PK), `workspace_id` (FK), `type` (`telegram` \| `email` \| `webhook`), `target`, `cooldown_min`, `is_active`, timestamps |
| `alerts` | Sent alert history | `id` (PK), `alert_channel_id` (FK), `monitor_id` (FK, nullable), `incident_id` (FK, nullable), `type` (`down` \| `recovery` \| `ssl` \| `test`), `status` (`sent` \| `failed`), `message` (nullable), `sent_at` |

**Relationships**

- The workspace Owner is identified by `workspaces.owner_id`. `user_workspace.role` stores only `admin` or `member` (default `member`). The owner is not stored in `user_workspace`; backend authorization must check `owner_id` as well as the pivot role.
- `users` 1:N `workspaces` through `owner_id`; `users` M:N `workspaces` through `user_workspace`
- `workspaces` 1:N `monitors` and 1:N `alert_channels`
- `monitors` 1:N `check_logs`, 1:N `incidents`, and 1:N `alerts`
- `alert_channels` 1:N `alerts`; `incidents` 1:N `alerts`

Laravel framework tables (`password_reset_tokens`, `sessions`, `jobs`, `failed_jobs`) are generated by the framework and are not part of the ERD.

```bash
mysql -u root -p < database/schema.sql
```

---

## Local Setup

The `develop` branch contains the Laravel 12 project with the Observer X migrations, models, factories, and seeders.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run dev
```

Create the MySQL database first if it does not already exist:

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS observer_x CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Then start the app with `php artisan serve`. Queue workers can be started with `php artisan queue:work`.

---

## Frontend

The frontend design from Abdulkarim is in the Laravel view tree. Layouts live in `resources/views/layouts/`, and designed screens cover the dashboard, monitors, incidents, alert channels, and alerts. Auth, workspace, and public status pages are still placeholders. Named GET routes are listed in [`docs/FRONTEND.md`](docs/FRONTEND.md).

```bash
npm install
npm run dev
```

Chart.js is imported in `resources/js/app.js` for the response-time chart and 30-day uptime bars. The public status page must not include Subscribe to Updates, a Stay Informed panel, or scheduled maintenance.

---

## 6-Week Roadmap

Phase 1 (Weeks 1–4) delivers the core MVP. Phase 2 (Weeks 5–6) covers enhancements, defense preparation, and handover.

| Week | Phase | Weekly Deliverables |
| --- | --- | --- |
| Week 1 | Phase 1: MVP | SRS + MySQL Workbench ERD, GitHub & Trello setup, Migrations & Seeders |
| Week 2 | Phase 1: MVP | Auth, Workspaces & Policies, Monitors CRUD, Blade + Tailwind Dashboard |
| Week 3 | Phase 1: MVP | Scheduler, Queue Jobs, HTTP/Latency/SSL/Keyword checks, Auto Incidents |
| Week 4 | Phase 1: MVP | Telegram/Email/Webhook alerts, `/status/{slug}`, Chart.js, 100% MVP QA |
| Week 5 | Phase 2: Polish | PDF/CSV exports, latency comparison, smart Cooldown, mobile UX polish |
| Week 6 | Phase 2: Defense | Load & security tests, live Demo Server setup, defense rehearsal & handover |

**48-hour database-first rule:** Member 01 delivers Migrations and Seeders within the first 48 hours so all four developers can work in parallel on GitHub branches.

---

## Git Branching & Collaboration Workflow

| Branch | Purpose |
| --- | --- |
| `main` | Stable, instructor-facing submission history |
| `develop` | Integration branch for completed feature work |
| `feature/*` | Short-lived branches for one developer and one concern |

Feature branches follow the layer split:

- `feature/db-*` — schema, migrations, models, seeders, uptime/latency queries
- `feature/backend-*` — auth, workspaces, policies, CRUD, status-page data
- `feature/engine-*` — scheduler, queues, HTTP/SSL/keyword checks, incidents, alerts
- `feature/ui-*` — Blade, Tailwind, Chart.js, dashboard, and public status page

Typical flow:

1. Branch from `develop`.
2. Open a pull request back into `develop`.
3. Merge `develop` into `main` for graded milestones.

See [CONTRIBUTING.md](CONTRIBUTING.md) for commit conventions, review expectations, and the parallel 4-developer workflow.

---

## User Classes

| User class | Role | Key permissions |
| --- | --- | --- |
| Owner | Workspace creator | Full control: settings, invites/roles, monitors, channels, status page, workspace deletion |
| Admin | Operational manager | Add/edit/pause/delete monitors, configure and test alert channels, manage incidents, export reports |
| Member | Read-only observer | View dashboard KPIs, latency charts, check logs, and incidents |
| Public visitor | Unauthenticated user | View `/status/{slug}` health, 30-day uptime bars, and incident history |

---

## Initial Submission Checklist

- Approved IEEE 830 SRS (28 functional requirements, 12 non-functional requirements, 8 use cases)
- MySQL Workbench ERD covering the 8 core tables
- Importable MySQL schema aligned with the ERD
- GitHub `main` and `develop` branches
- Corvane Dashboard and Public Status Page mockups
