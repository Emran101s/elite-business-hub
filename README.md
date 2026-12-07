# ORBIT

Event operating system. **Phase 1: Premium V4 shell, sign-in and empty-state workspaces.**
No event-management business functionality yet.

**Shell approved by Emran on 2026-12-07** as the base for later phases.

**Parity with the original V4 is still unverified.** Built from `design-reference/orbit-v4-handoff.md` and
`design-reference/orbit-v4-starter.jsx`. The original V4 canvas source and its screenshots
were not available, so parity with V4 has **not** been verified.

## Run

    composer install
    npm install
    copy .env.example .env      # first time only
    php artisan key:generate    # first time only
    php artisan migrate
    npm run build
    php artisan orbit:create-user
    php artisan serve

## Test

    php artisan test
    npm test

## Where things live

| Component | File | Behaviour | Tested by |
|---|---|---|---|
| Design tokens | `resources/css/app.css` | V4 palette and radii | screenshots |
| Modules, dock, widgets | `config/orbit.php` | one list drives all navigation | `ShellTest` |
| App shell | `resources/views/dashboard.blade.php` | landscape control room | screenshots |
| Header | `components/shell/header.blade.php` | event context, fullscreen, sign out | `ShellTest`; fullscreen untested |
| Module rail, dock | `components/shell/module-rail`, `floating-dock` | open module in active pane | browser check |
| Panes, resize handle | `components/shell/workspace-pane`, `split-handle` | split, swap, 50:50, drag, arrow keys | browser check, `npm test` |
| Floating widgets | `components/shell/floating-widget`, `widget-layer`, `widget-launcher` | add, drag, arrow keys, minimize, close, stacking | browser check, `npm test` |
| Empty state, dark header | `components/ui/` | shared by all modules | `ShellTest` |
| Layout and module state | `resources/js/workspace.js`, `shell.js` | held outside panes | `npm test` |
| Selection rules | `resources/js/selection.js` | bulk actions reach visible rows only | `npm test`, browser check in gallery |
| Component gallery | `resources/views/gallery/index.blade.php` | local development only | `ComponentGalleryTest` |
| Sign-in | `app/Http/Controllers/Auth/`, `app/Http/Requests/Auth/` | throttled, no public registration | `ShellTest` |

Layout, widget positions and Mission Notes are saved in the browser (per user), not on the server.

## Phase 2: shared components

Approved by Emran on 2026-12-07.

In `resources/views/components/ui/`: button, field, input, select, status-badge, metric-card,
search-filter-bar, data-table, bulk-action-bar, confirm-dialog, record-inspector,
activity-timeline, loading-state, empty-state. List behaviour is in `resources/js/data-table.js`
and `table.js`.

Review them in the **Components** module (last icon in the rail). It appears only when
`APP_ENV=local`, uses placeholder rows and saves nothing.

Not covered yet: server persistence, server-side validation and permissions, pagination,
and the document template (Phase 5).

## Rules for later phases

- Keep module data in `moduleStore.for(key)`, never inside a pane.
- Take bulk-action targets from `actionableIds()`, and call `pruneSelection()` when search or filter changes.
  Enforce the same limit and permissions on the server.

## Known differences from the starter

- Default panes are People and Calendar (specification), not Users and Clients.
- "Tasks list" added to the module rail (specification).
- Header adds active-event context, fullscreen, user name and sign out.
- No sample data or "DEMO" badge; Event Pulse shows no readiness figure.
- Mission Notes and Checkpoint widgets, minimize, and keyboard movement added.
- One widget of each type, not unlimited duplicates.
- Selected states highlighted in the rail and dock.
- Single-pane mode shows the active pane, not always pane A.
- 50:50 gives equal widths (the starter was off by 16px).

## Not done

- Roles and permissions, password reset, profile management.
- Server-side saving of widget layout.
- Widths below 1024px are not designed or checked.
