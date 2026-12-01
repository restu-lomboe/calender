# Calender Package — AI Development Guide

This file is the source of truth for AI agents working on `developerawam/calender`. Read it before analysing the package from scratch. `README.md` holds user-facing documentation.

## What this package is

- A Laravel package providing **Livewire 4** calendar components.
- `calendar-with-events` is the full component: month grid, CRUD modals, search, drag-and-drop, toasts.
- `calendar` is the simple component: month grid + date selection, no event CRUD.
- The UI is **custom native CSS**. It must work inside any host app, whether that app uses Tailwind, Bootstrap, or neither.
- The package is developed in its own repository and, in the host app, is symlinked at `vendor/developerawam/calender`. Edit the source at `calender/`, never the copy under `vendor/`.

## Repository map

| Path | Purpose |
| --- | --- |
| `src/Livewire/CalendarWithEvents.php` | Full calendar component logic |
| `src/Livewire/Calendar.php` | Simple calendar component logic |
| `src/Models/Event.php` | Default Eloquent model, table `calendar_events` |
| `src/Utils/CalendarHelper.php` | Month grid and day-name helpers |
| `src/Http/Controllers/CalenderAssetController.php` | Serves the stylesheet |
| `routes/web.php` | `calender.assets.css` route |
| `resources/views/livewire/calendar-with-events.blade.php` | Full UI |
| `resources/views/livewire/calendar.blade.php` | Simple UI |
| `resources/views/livewire/partials/icon.blade.php` | Inline SVG icon set |
| `resources/dist/calender.css` | The only stylesheet |
| `config/config.php` | Package configuration |
| `database/migrations/*` | `calendar_events` schema |
| `tests/` | Package tests (sparse; do not delete) |

## Non-negotiable rules

1. **Native UI only.** Do not reintroduce Tailwind, Bootstrap, utility-class markup, or a `ui_framework` option. All markup must stand alone.
2. **Scope every style** under `.calender-app`. Use the existing `cal-*` class naming and `--cal-*` design tokens. Do not add global selectors or hard-coded colours when a token exists.
3. **Load CSS once per page** via Livewire's `@assets` directive and `route('calender.assets.css')`. Do not add a Vite entry, CDN link, or framework stylesheet.
4. **Respect the published-asset override.** The controller serves `public/vendor/calender/calender.css` when it exists, otherwise the bundled `resources/dist/calender.css`. If UI changes do not appear, check for a stale published copy and republish with `php artisan vendor:publish --tag=calender-assets --force`.
5. **Icons are inline SVGs** from `partials/icon.blade.php`. Add a new icon there instead of pulling in an icon font or external library.
6. **Dark mode is token-based.** Auto mode uses `prefers-color-scheme`; manual mode uses `[data-theme="dark"]` / `[data-theme="light"]` on `.calender-app` or an ancestor, and a `.dark` ancestor also enables dark mode so class-based host themes (for example Tailwind) work. Never force a light/dark colour directly.
7. **Validate outside `try/catch`.** Validation errors must bubble up so `@error` works. Only wrap persistence/operations that can throw.
8. **Persist through `eventFormData()`.** It normalises `reminder_minutes` (`null`/empty → `0`, meaning no reminder), converts empty `organizer`/`guest_list` to `null`, and keeps the NOT-NULL-safe reminder behaviour.
9. **Keep Livewire state server-side.** Use public properties and validated actions; avoid client-only state for data that matters.
10. **Verify changes** with the commands below before handing work back. Do not claim tests were run when they were not.

## UI conventions

- Root element: `<div class="calender-app">`.
- Main layout: `.cal-layout` → `.cal-main` + `.cal-side`; cards use `.cal-card`.
- Toolbar: `.cal-head`, `.cal-toolbar`, `.cal-toolbar-title`, `.cal-toolbar-controls`, `.cal-title`, `.cal-subtitle`.
- Calendar: `.cal-body`, `.cal-weekdays`, `.cal-weekday`, `.cal-grid`, `.cal-week`, `.cal-day`, `.cal-day-head`, `.cal-day-num`, `.cal-day-count`, `.cal-chip`.
- Controls: `.cal-btn`, `.cal-btn--primary`, `.cal-btn--ghost`, `.cal-btn--icon`, `.cal-btn--danger`, `.cal-btn--danger-solid`; inputs use `.cal-input`, `.cal-textarea`, `.cal-select`, `.cal-label`, `.cal-field`, `.cal-error`, `.cal-swatch`.
- Overlays: `.cal-modal`, `.cal-modal-backdrop`, `.cal-modal-layer`, `.cal-modal--form`, `.cal-modal--detail`, `.cal-modal--confirm`, `.cal-modal-head`, `.cal-modal-body`, `.cal-modal-foot`; toasts use `.cal-toasts` / `.cal-toast` / `.cal-alert`.
- Responsive breakpoints are in `resources/dist/calender.css`; keep the 7-column grid and mobile stacking intact.
- Use `wire:key` on repeated items when adding lists.

## Component behaviour

### `CalendarWithEvents`

Key public state: `year`, `month`, `events`, `dayEvents`, `selectedDate`, `searchQuery`, `searchResults`, `showEventModal`, `showViewModal`, `showDeleteModal`, `deletingEventId`, `deletingEventTitle`, `isEditingEvent`, `viewingEventId`, `eventForm`, `useCustomForm`, `customFormView`.

Key actions:

- `loadCalendar()`, `loadEvents()` — refresh grid and month events.
- `previousMonth()`, `nextMonth()`, `today()`, `updateMonth()`, `updateYear()` — navigation.
- `selectDate($date)`, `openNewEvent()`, `closeEventModal()`.
- `saveEvent()` — create; validates `eventForm.title`, `start_date`, `end_date` (`after_or_equal`).
- `viewEvent($id)`, `editEvent($id)`, `updateEvent()`, `closeViewModal()`.
- `confirmDelete($id)`, `cancelDelete()`, `deleteEvent($id = null)` — deletion is confirmed through the in-app alert dialog; `deleteEvent()` uses `deletingEventId` when no argument is passed. Do not reintroduce `wire:confirm`.
- `dropEventOnDate($id, $date)`, `setDraggedEvent($id)` — drag-and-drop.
- `searchEvents()`, `updatedSearchQuery()`, `clearSearch()` — search across title, description, location.

Browser events dispatched: `eventCreated`, `eventUpdated`, `eventDeleted`.

### `Calendar`

Simple month picker. `selectDate($date)` sets `selectedDate` and dispatches `dateSelected` with `{ date: 'Y-m-d' }` (listen with `event.detail.date` in the browser).

## Data model

- Table: `calendar_events`.
- `guest_list` is cast to `array`; the form treats it as a textarea. Accept both shapes when rendering.
- `reminder_minutes` is nullable; `0` means "no reminder". New installs use the nullable migration.
- Supported colours: `blue`, `red`, `green`, `yellow`, `purple`, `pink`, `orange`.
- `Event::getDisplayColor()` maps those names to hex values; keep the palette in sync with the view's `$colorPalette` and the CSS where relevant.

## Configuration reality

- `form_fields` is wired into the view. Keep required fields (`title`, `start_date`, `end_date`) visible.
- `event_model` is **reserved but not wired yet**: `CalendarWithEvents` still calls `Event::` statically in several places. Do not document it as working until that is refactored.
- `timezone`, `days_shown_in_week`, `first_day_of_week`, `date_format`, `time_format`, `enable_guests`, `enable_reminders`, `default_reminder_time` are also reserved/not wired.
- Do not add `ui_framework` or `CALENDAR_UI_FRAMEWORK` back.

## Known technical debt / likely next work

- Wire the configurable event model end-to-end. Replace every hard-coded `Event::` call (`loadEvents`, `saveEvent`, `viewEvent`, `editEvent`, `updateEvent`, `deleteEvent`, `dropEventOnDate`, `searchEvents`) with the configured class; the unused `getEventModel()` is a starting point. A custom model must expose `getEventsForRange()` and `getDisplayColor()`.
- Add authorization/scoping and per-user event isolation.
- Implement or remove the unused `viewType` week/day claims.
- Add tests for validation, CRUD, search, drag-and-drop, and the asset route.
- Clean up leftover debug logging and unused public properties where safe.
- Keep the README accurate when behaviour changes; do not claim unimplemented features.

## Verification

Run from the host app root unless noted:

```bash
# PHP formatting for changed package files
vendor/bin/pint calender/src calender/config calender/database --format agent

# Blade syntax check
php artisan view:cache && php artisan view:clear

# Asset route + component routes
php artisan route:list --name=calender

# Migration status (the reminder migration may be pending)
php artisan migrate:status
```

There is no required automated test suite for UI work; the maintainer tests manually. Run targeted PHPUnit tests when you touch covered logic.

## Change checklist

- [ ] UI uses native classes/tokens only.
- [ ] CSS stays scoped to `.calender-app`.
- [ ] Dark mode still works via tokens.
- [ ] Validation errors remain visible inline.
- [ ] Delete uses the in-app confirmation dialog, not `wire:confirm`.
- [ ] `eventFormData()` is used for create/update.
- [ ] Browser event names unchanged unless the README is updated.
- [ ] README/config comments match reality.
- [ ] Pint and Blade checks pass.
