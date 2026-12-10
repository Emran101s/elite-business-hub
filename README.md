# ORBIT

Event operating system: Laravel, Blade, Tailwind CSS and Alpine.js.
Handoff phases 1 to 6 are built.

**Visual design.** The interface follows a soft-surface, single-accent style taken from three screen recordings Emran supplied (warm grey canvas, white rounded cards, orange accent, black pill buttons, round icon buttons). That replaced the earlier Premium V4 look (cream, gold and navy). Only the design language is reused: the recordings show another product, whose name, content and imagery are not used here. The AI assistant, voice mode and charts in the recordings are not built.

**Parity with the original V4 is unverified**, and it is no longer a goal for the look. The structure was
built from `design-reference/orbit-v4-handoff.md` and `design-reference/orbit-v4-starter.jsx`. The original
V4 canvas source and its screenshots were never available.

Emran approved the shell (Phase 1) and shared components (Phase 2) on 2026-12-07.
Phases 3 to 6 have not been reviewed yet.

## Run

    composer install
    npm install
    copy .env.example .env      # first time only
    php artisan key:generate    # first time only
    php artisan migrate         # run again after every update; offers to create the database
    npm run build
    php artisan orbit:create-user

Then open the site through Laravel Herd, or run `php artisan serve`.

`orbit:create-user` asks whether the account is an Administrator. The first one should be.

**Database.** The app uses MySQL: `.env.example` points at a database named `orbit` on `127.0.0.1:3306`
as `root` with no password, which matches Laravel Herd's MySQL service. Change the `DB_*` values in
`.env` for any other server. Sessions, cache and the queue are stored there too, so MySQL must be running.

**First load is slow on Windows.** After views change, the first page load can take about 30 seconds,
because each freshly compiled view is slow to read the first time (antivirus scanning is the likely
cause). Later loads are fast. The dashboard allows 120 seconds when `APP_ENV=local`.

### Printed documents

Set these in `.env`. Nothing is invented when they are empty; the print page warns instead.

    ORBIT_COMPANY_NAME=
    ORBIT_COMPANY_ADDRESS=
    ORBIT_COMPANY_EMAIL=
    ORBIT_COMPANY_PHONE=
    ORBIT_COMPANY_TAX_NUMBER=

## Test

    php artisan test
    npm test

The PHP tests run on an in-memory SQLite database (`phpunit.xml`). They rebuild whatever database they
connect to, so `tests/TestCase.php` refuses to start unless that is in-memory SQLite or a database whose
name ends in `_test`.

## Roles

| Action | Administrator | Staff |
|---|---|---|
| View everything | yes | yes |
| Add, edit or remove users; set roles | yes | no |
| Add and edit clients, contacts, events, tasks, calendar, opportunities, documents | yes | yes |
| Log client activities; issue, pay, fulfil or cancel documents | yes | yes |
| Delete records, including client contacts | yes | no |

The last active Administrator cannot be removed or demoted.

## Invoices and sales orders

- JOD, held as integer fils. Each line takes up to three taxes, each simple or compound.
- No tax name or rate is preset. **ORBIT does not give tax advice**: confirm rates with an accountant.
- Amounts and each tax round half up, per line.
- Only drafts can be edited or deleted. Issued documents are cancelled, never deleted.
- Numbers (`INV-2026-0001`, `SO-2026-0001`) are never reused.
- Client details are frozen on the document when it leaves Draft. Company details are not frozen.
- PDF: open "Print or save PDF" and use the browser's print dialog.
- These documents have not been checked against Jordanian e-invoicing or tax invoice requirements.

## Implementation matrix

"Backend" means saved on the server with validation and permissions. Parity status is the same for every
row: **unverified against original V4**.

| Component | File | Behaviour | Data | Tests |
|---|---|---|---|---|
| Design tokens | `resources/css/app.css` | warm greys, one orange accent, black pill buttons, soft shadows | n/a | screenshots |
| Shell, header, rail, dock | `views/dashboard.blade.php`, `components/shell/` | landscape control room | n/a | `ShellTest`, `tests/js/shell.test.js`; fullscreen untested |
| Panes and widgets | `resources/js/workspace.js`, `shell.js` | split, swap, resize, drag, minimize | backend (per account) and browser | `tests/js/workspace.test.js` |
| Sign-in | `app/Http/Controllers/Auth/` | throttled, no public registration | backend | `ShellTest` |
| Shared components | `components/ui/` | table, bulk bar, dialogs, inspector, forms | n/a | `ComponentGalleryTest`, `ShellTest`, `table.test.js`, `confirm.test.js`, `dialogs.test.js`, `bulk-delete.test.js` |
| Users | `modules/users`, `UserController` | list, roles, status, bulk actions | backend | `DirectoryApiTest` |
| Clients and contacts | `modules/clients`, `ClientController`, `ContactController`, `ActivityController` | list, contacts, activity history | backend | `DirectoryApiTest` |
| Events | `components/shell/event-switcher`, `EventController` | choose and edit the active event | backend | `DirectoryApiTest`, `OperationsApiTest`, `event-editor.test.js` |
| Tasks, board, timeline | `modules/tasks`, `board`, `timeline`, `TaskController` | bulk edits, drag, dependencies | backend | `OperationsApiTest`, `insights.test.js` |
| Calendar | `modules/calendar`, `CalendarController` | month, week, agenda, layers | backend | `OperationsApiTest`, `insights.test.js` |
| CRM | `modules/crm`, `OpportunityController` | pipeline, weighted forecast | backend | `OperationsApiTest`, `insights.test.js` |
| Cards, People | `modules/cards`, `people` | read-only summaries of the active event | derived from backend | `insights.test.js` (figures); browser check |
| Invoice, Sales order | `components/ui/document-module`, `DocumentController`, `DocumentTotals` | line taxes, status steps, numbering | backend | `DocumentApiTest`, `document-totals.test.js`, `document-view.test.js` |
| Print view | `views/documents/print.blade.php` | A4 print styles | backend | `DocumentApiTest`; one PDF checked by eye |
| Component gallery | `views/gallery/` | local development only | demo, saves nothing | `ComponentGalleryTest` |

Checked by hand in Chrome at 1440x900, with layout screenshots at 1920x1080 and 1024x768 in
`design-reference/screenshots/`. Lighthouse accessibility (snapshot of one screen, 1440x900): 100.
There are no automated browser tests, and no screen reader or other browser was tried.

## Rules for new work

- Keep module UI state in `moduleStore.for(key)` and server records in `Alpine.store('data')`.
- Take bulk-action targets from `actionableIds()`; enforce the same limit and permissions on the server.
- Ask for confirmation with `$store.confirm.ask({ title, message, ... })` and await the answer. The one dialog lives in the base layout: do not render a dialog per module or call `window.confirm`.
- Render icons with `svg()`. `<x-lucide-*>` writes an extra compiled view per use and slows cold loads.
- Change `DocumentTotals.php` and `document-totals.js` together; both read `tests/fixtures/document-totals.json`.

## Differences from the starter

- Default panes are People and Calendar (specification), not Users and Clients.
- "Tasks list" added to the module rail (specification).
- Header adds the active-event selector, fullscreen, user name and sign out.
- People shows the team with tasks in the event and the client's contacts.
- No sample data or "DEMO" badge.
- Mission Notes and Checkpoint widgets, minimize, and keyboard movement added.
- One widget of each type, not unlimited duplicates.
- Selected states highlighted in the rail and dock.
- Single-pane mode shows the active pane, not always pane A.
- 50:50 gives equal widths (the starter was off by 16px).

## Not done

- Password reset, email invitations and profile management. Administrators set passwords.
- Pagination: lists load every record.
- File uploads, exports other than printing, and email sending.
- Widget layout is saved per account, not per event.
- A soft-deleted user's email address stays taken.
- If a board or pipeline move fails offline, the card's menu keeps the attempted value (the error says it was not saved).
- Widths below 1024px are not designed or checked.
