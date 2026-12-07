# ORBIT Premium V4: Pixel-Faithful Claude Code Implementation Handoff

## Mandatory instruction
Implement the approved **ORBIT Premium V4 Landscape Control Room** as a production-quality application UI. **Do not redesign it.** The existing React canvas source titled `ORBIT — Future Control Room V2.page`, showing `PREMIUM / V4`, is the visual and interaction source of truth. Obtain that complete source from Emran and place it in the repository as `design-reference/orbit-v4-reference.jsx` BEFORE implementation. Obtain screenshots at 1440x900 and 1920x1080 (plus split-screen and floating widgets). If those references are missing, STOP before claiming pixel parity. The requirements below are an implementation specification, not a substitute for the actual reference code/screenshots.

## Project context and boundaries
ORBIT is an event operating system for event-management companies, separate from Elite EMS. This handoff covers the **front-end design system and reusable operational components**, not a replacement of the entire application architecture. Work in the existing repository and inspect its framework, routing, styling, authentication, and conventions before changing code. The user's development direction has involved Laravel + Tailwind and Claude Code; do not introduce React into an existing Blade/Laravel app without an explicit architectural decision. If the repository is Laravel/Blade, faithfully port the canvas React behavior into Blade/Alpine or the existing supported interaction layer, using Tailwind. If it is already React, reuse the React components. Do not introduce Livewire or Vue unless the current repository already requires them and Emran approves. English-first UI; preserve support for Arabic names and RTL-ready data where necessary, without adding Arabic UI screens.

## Absolute visual lock: Premium V4
These items are approved and **must not change** while adding components:
- Landscape, wide control-room composition with large white central workspace and an iPad Pro / mission-control feel.
- Outer background `#E9EDF3`; main canvas `#FAFBFC`; white `#FFFFFF` surfaces.
- Navy `#17263E` for floating dock, widget title bars, dark card headers, key action surfaces.
- Champagne amber `#E9AD52` for important actions, focus accents, selected states; muted amber `#A8752E` and pale amber `#FFF1DA`/`#FFF3DE`.
- Cyan `#39BFC7` used sparingly for active or live signals; silver borders `#E3E8EF`; primary text `#243247`.
- Dimensional cards, restrained radius (roughly 13–22px), subtle layered shadows, no hexagonal motifs, no cartoon-like treatments, no generic SaaS dashboard redesign.
- Dark navy **headers on operational cards and floating widgets**. The floating **Quick Actions** and **Event Pulse** cards are essential, not optional decorations.
- Compact upper bar with ORBIT branding, active event context, V4 identity, and fullscreen affordance.
- Compact left module rail, center workspace, optional two-pane layout, and the **dark floating bottom dock**.
- Floating widgets can be dragged by their dark header, closed, and added through the floating Widgets button. Do not obscure essential controls; bound movement to the viewport and preserve keyboard accessibility.
- Original default V4 workflow: a 60:40 two-pane landscape layout (People on left, Calendar or Program on right). Pane selection, active pane, swap, 50:50 reset, drag-to-resize and single-pane mode all work.
- Keep the design consistent at desktop 1920x1080, 1440x900, and tablet landscape 1024x768. Smaller widths may scroll internal components instead of destroying layout.

## Component library to implement inside the locked V4 shell
Build all of these as real reusable components. No placeholder view should silently render an unrelated generic overview.

### 1. Users List
- Premium navy title bar with amber `Add user` CTA.
- KPI strip (total, active, invited); search; status filter; sortable table; avatar initials; user name/email; role/team; access; status; row action.
- Checkbox per row plus Select All **for currently filtered visible rows**. Indeterminate state when partially selected.
- Selection-aware navy floating/bulk action bar: count, mark active, mark inactive, clear selection, delete selected with confirmation. Do not mutate hidden/unselected rows.
- Side inspector: profile, email, role, team, status, access scope; edit controls where appropriate.
- Add User form with validation, role and team; sample-data mode clearly marked.
- Authorization: in real implementation, restrict user changes and role assignment to permitted administrators; audit changes.

### 2. Clients List
- Same list system and V4 appearance, with company avatar, company/contact, industry, projects, status and action.
- Search/filter/sort; Select All and row selection; bulk active/inactive/prospect actions; confirmed deletion; clear selection.
- Side inspector with company details, contacts, projects and **activity timeline**.
- Activity timeline: chronological items with icon, type, timestamp, author and text. Types: call, email, meeting, proposal, note, follow-up, status change. Allow a new activity to be logged with type and description. Include an empty state. Persist to backend in production; use local state only in demo mode.
- Do not invent real client communications. Demo timeline entries must be explicitly marked illustrative.

### 3. Tasks List
- Table with title, owner, priority, due date, status, workstream and actions.
- Create/edit task, search/filter, status updates, multi-select and bulk status/assignment as allowed.

### 4. Kanban Task Board
- To do / In progress / Review / Done columns, counts, cards, owner avatar, priority, due date, tags.
- Drag between columns with persistent status updates; accessible select-menu alternative for keyboard/touch.

### 5. Timeline / Gantt
- Workstreams, date header, colored bars, milestones, dependencies, zoom/date navigation and detail inspector. Use event-specific tasks, not generic project placeholders.

### 6. Calendar
- Month / Week / Agenda tabs, date navigation, selected-day contextual panel, event categories/layers (production, logistics, approvals, etc.), colored event chips, day details, new activity interaction.
- Preserve V4 colors and dark contextual card treatment.

### 7. CRM Pipeline
- Qualified / Proposal / Negotiation / Won stages; opportunity cards with client, value in JOD, owner, confidence, next action; totals and weighted forecast; opportunity inspector; stage changes.
- CRM is client/event sales workflow, not a general accounting integration.

### 8. Invoice template and Sales Order template
- Distinct document types with company/client details, document ID, dates, line items, quantity, rate, amount, subtotal, tax rows, grand total, terms, status and print/PDF-ready layout.
- Currency defaults to JOD. Tax must be **configurable per line item**. Do not hard-code 16% for all lines: Jordan hotel items can involve service charges and VAT different from non-hotel items. Display sample rates as illustrative, never authoritative tax advice.
- Preserve the premium V4 app shell around editable documents, and create separate print styles.

### 9. Cards library
- KPI, readiness, event pulse, alert, operational health, progress, client summary, financial event snapshot and quick-action cards. Dark header and floating variants where appropriate.

### 10. Floating widgets
- Event Pulse, Quick Actions, Mission Notes, Checkpoint. Dark navy draggable header, amber grip/action accent, close button, add-widget menu, bounded drag, z-order, optional minimize. Save position per user/event if backend exists. Avoid blocking the dock or dialogs.

## Shared component contracts
Create reusable primitives: `AppShell`, `EventContextHeader`, `ModuleRail`, `FloatingDock`, `WorkspaceManager`, `WorkspacePane`, `SplitResizeHandle`, `FloatingWidget`, `WidgetLauncher`, `DarkCardHeader`, `MetricCard`, `StatusBadge`, `DataTable`, `BulkActionBar`, `SearchFilterBar`, `RecordInspector`, `ActivityTimeline`, `DocumentTemplate`, `ConfirmDialog`, `EmptyState`, `LoadingState`.

Use one design-token source (CSS variables/Tailwind theme) and one spacing/typography scale. All modules use the same buttons, borders, shadows, field styles, dark headers, hover/focus states, and keyboard behavior. Support screen reader labels and contrast. Keep functional state outside transient child components where navigation would otherwise reset edits unexpectedly.

## Data model guidance
- User: id, name, email, role, team, status, access scope, timestamps.
- Client: id, company name, industry, status, primary contact, contacts, project count, timestamps.
- ClientActivity: id, client id, type, body, author id, occurred at, optional related opportunity/event.
- Task: id, event id, title, owner id, status, priority, due date, workstream.
- Opportunity: id, client id, event/project, stage, JOD amount, confidence, owner, next action.
- Invoice / SalesOrder: id, client id, event id, lines, tax config, currency, status, dates, terms.
- WidgetLayout: user id, event id, type, x/y, z-index, minimized state.

Never use a contact email as a database primary key. Sample identities and amounts in the canvas are demo fixtures, not confirmed business records. Respect permission checks for bulk operations. Deletion requires explicit confirmation and preferably soft delete/audit logging.

## Implementation sequence and checkpoints
**Phase 0: Reference capture and audit**
1. Read `design-reference/orbit-v4-reference.jsx` and compare screenshots; inventory every visible V4 element and interaction.
2. Inspect existing repository and report architecture, reusable components, gaps and potential conflicts.
3. Produce a V4 visual parity checklist and map each original element to its implementation file. No coding until reference is available.

**Phase 1: Freeze and reproduce V4 shell**
Implement header, rail, workspace, split controls, dock, dark card headers, floating Event Pulse and Quick Actions, widget manager. Produce screenshots and get approval. Do not add new modules until V4 shell matches.

**Phase 2: Shared component system**
Tokens, tables, controls, badges, inspector, forms, activity timeline, dialog, responsive behavior. Show a component gallery **inside V4**, not a new design studio shell.

**Phase 3: Directory views**
Users and Clients with selection, bulk actions, inspector, add/edit, activity timeline. Verify actions on filtered lists and confirmation behavior.

**Phase 4: Operational views**
Tasks, Kanban, Timeline, Calendar, CRM, Cards. Implement real interactions and sample fixtures where backend unavailable.

**Phase 5: Commercial documents**
Invoice and Sales Order with JOD, configurable line tax, print styles and clear demo/production separation.

**Phase 6: Integration and QA**
Connect to actual backend only after component approval; role-aware API calls, loading/errors, persistence, tests, accessibility and regression screenshots.

## Visual regression and acceptance gates
- Capture side-by-side reference vs implementation screenshots at 1920x1080, 1440x900 and 1024x768. Compare dimensions, spacing, colors, radius, shadows, typography, dock placement, headers, widget positions and split ratios. Document any deviations and fix them before proceeding.
- Functional tests: split on/off, 60:40/50:50/drag, pane swap, module selection, widget add/drag/close, list search/filter, visible Select All, individual row selection, bulk status, confirm deletion, client activity logging, Kanban drag, calendar navigation, document calculations.
- Preserve all approved V4 UI during new module work. No unrequested palette, shell, navigation or card-style changes.
- Provide an implementation matrix: component | file | behavior | demo/backend | tests | parity status.
- No false claim of 100% parity: if screenshots or original code are missing, state exactly what cannot be verified.

## Exact instruction to Claude Code
"Start by reading the actual ORBIT Premium V4 reference code and screenshots. Reproduce the approved shell faithfully before creating the component library. Keep dark navy card/widget headers, the floating Quick Actions and Event Pulse cards, the landscape split workspace, bottom floating dock, and the exact premium palette. Add Users List, Clients List with bulk actions and activity timeline, Tasks, Kanban, Timeline, Calendar, CRM, Invoice, Sales Order and Cards inside that shell. Implement in phases with screenshot comparison and tests. Do not redesign the shell or change framework without approval. At each checkpoint, show the visual result, changed files, tests and remaining deviations."
