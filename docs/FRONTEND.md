# Frontend setup

This document is for the Observer X frontend designer. Abdulkarim's TailAdmin-based design has been moved into the Laravel view tree. Auth, workspace, and public status screens are still placeholders.

## Where files live

| Area | Path |
| --- | --- |
| App layout (sidebar/header slots) | `resources/views/layouts/app.blade.php` |
| Guest layout (auth and public status page) | `resources/views/layouts/guest.blade.php` |
| Reusable Blade components | `resources/views/components/` |
| Auth pages | `resources/views/auth/` |
| Dashboard | `resources/views/dashboard/` |
| Monitors | `resources/views/monitors/` |
| Incidents | `resources/views/incidents/` |
| Alert channels | `resources/views/alert-channels/` |
| Alerts history | `resources/views/alerts/` |
| Workspace settings and members | `resources/views/workspaces/` |
| Public status page | `resources/views/status/show.blade.php` |
| CSS entry | `resources/css/app.css` |
| JS entry (Chart.js is imported here) | `resources/js/app.js` |

Tailwind CSS v4 is already enabled through Vite. Chart.js and Alpine.js are installed. `resources/js/app.js` starts Alpine and exposes `window.Chart`.

Designed screens currently use local demo data in `resources/views/**/demo-*.php`. The backend developer should replace that with real view data.

## Run the frontend

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run dev
php artisan serve
```

Use `npm run build` for a production asset build.

## Temporary route names

These GET routes are temporary. The backend developer will replace them with controllers.

| Route name | URL | View |
| --- | --- | --- |
| `login` | `/login` | `auth.login` |
| `register` | `/register` | `auth.register` |
| `password.request` | `/forgot-password` | `auth.forgot-password` |
| `dashboard` | `/dashboard` | `dashboard.index` |
| `monitors.index` | `/monitors` | `monitors.index` |
| `monitors.create` | `/monitors/create` | `monitors.create` |
| `monitors.show` | `/monitors/{monitor}` | `monitors.show` |
| `monitors.edit` | `/monitors/{monitor}/edit` | `monitors.edit` |
| `incidents.index` | `/incidents` | `incidents.index` |
| `incidents.show` | `/incidents/{incident}` | `incidents.show` |
| `alert-channels.index` | `/alert-channels` | `alert-channels.index` |
| `alert-channels.create` | `/alert-channels/create` | `alert-channels.create` |
| `alert-channels.edit` | `/alert-channels/{alertChannel}/edit` | `alert-channels.edit` |
| `alerts.index` | `/alerts` | `alerts.index` |
| `workspaces.settings` | `/workspaces/settings` | `workspaces.settings` |
| `workspaces.members` | `/workspaces/members` | `workspaces.members` |
| `status.show` | `/status/{slug}` | `status.show` |

## SRS notes for the design

- Use Chart.js for the response-time line chart and the 30-day uptime bars.
- `Monitor::dailyUptime()` returns only days that have checks. Fill missing days as gaps.
- The public status page must **not** include Subscribe to Updates, a Stay Informed panel, or scheduled maintenance. Those items are future work.
- Workspace owner is `workspaces.owner_id`. Admin and Member roles live on `user_workspace`.
