# 📅 Calendar Package for Laravel

Build interactive, Google Calendar–style calendars in Laravel with **Livewire 4**. The UI is written as a self-contained, framework-agnostic component: no Tailwind, Bootstrap, or other CSS framework is required — it works inside any application.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/developerawam/calender.svg?style=flat-square)](https://packagist.org/packages/developerawam/calender)
[![Total Downloads](https://img.shields.io/packagist/dt/developerawam/calender.svg?style=flat-square)](https://packagist.org/packages/developerawam/calender)
[![License](https://img.shields.io/packagist/l/developerawam/calender.svg?style=flat-square)](LICENSE.md)

## 📋 Requirements

- **PHP**: 8.1+
- **Laravel**: 11, 12, or 13 (the Composer constraint also allows 8–10)
- **Livewire**: 4 (the UI uses the `@assets` directive)
- **CSS framework**: none — the package ships its own scoped stylesheet
- **Database**: any Laravel-supported driver (SQLite, MySQL, PostgreSQL, etc.)

## ✨ Features

- **Month view** with date selection
- **Create, view, edit, and delete** events through modals
- **Color-coded events** with 7 preset colors
- **Global search** across title, description, and location
- **Drag & drop** event rescheduling
- **All-day and multi-day** events
- **Native UI** — scoped under `.calender-app`, safe to drop into any layout
- **Dark mode** — follows `prefers-color-scheme` automatically, responds to a `.dark` ancestor, and supports manual `data-theme` overrides
- **Responsive** layout for desktop, tablet, and mobile
- **Optional simple calendar** component for date picking only

## 📦 Installation

### 1. Install the package

```bash
composer require developerawam/calender
```

### 2. Publish the configuration (optional)

```bash
php artisan vendor:publish --tag=calender-config
```

### 3. Run migrations

Migrations are loaded automatically from the package. Publishing them is optional:

```bash
# Optional, if you want to edit the migrations locally
php artisan vendor:publish --tag=calender-migrations

php artisan migrate
```

The package creates a `calendar_events` table.

### 4. Styles

No build step is required. Each component loads the stylesheet once per page through Livewire's `@assets` directive:

```blade
@assets
    <link rel="stylesheet" href="{{ route('calender.assets.css') }}">
@endassets
```

The route serves the bundled CSS, or the published copy when present. If you want to customise the stylesheet, publish it:

```bash
php artisan vendor:publish --tag=calender-assets
# → public/vendor/calender/calender.css
```

You can also publish the views to customise the markup:

```bash
php artisan vendor:publish --tag=calender-views
# → resources/views/vendor/calender/
```

## 🚀 Usage

### Calendar with events

```blade
<livewire:calendar-with-events />
```

### Simple date picker

```blade
<livewire:calendar />
```

The simple calendar does not manage events. It dispatches a `dateSelected` browser event when a day is clicked:

```blade
<livewire:calendar />

@script
<script>
    $wire.on('dateSelected', (event) => {
        console.log(event.detail.date); // "2026-12-01"
    });
</script>
@endscript
```

### Custom form

Each calendar instance can use its own Blade form:

```blade
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.custom-event-form'"
/>
```

## ⚙️ Configuration

Publish the config file first:

```bash
php artisan vendor:publish --tag=calender-config
```

### Form fields

Show or hide fields in the event form (`config/calender.php`):

```php
'form_fields' => [
    'title' => true,
    'description' => true,
    'start_date' => true,
    'end_date' => true,
    'start_time' => true,
    'end_time' => true,
    'is_all_day' => true,
    'location' => true,
    'color' => true,
    'reminder_minutes' => false, // optional fields, hidden by default
    'organizer' => false,
    'guest_list' => false,
],
```

`title`, `start_date`, and `end_date` are required by validation and should stay visible.

### Environment variables

```env
# Only used when the config file is published and reads this value
CALENDAR_EVENT_MODEL=App\Models\Event
```

> **Note:** `event_model` is reserved for a future release. The component currently uses the built-in `Developerawam\Calender\Models\Event` model. Other keys in `config/calender.php` (`timezone`, `first_day_of_week`, `days_shown_in_week`, `enable_guests`, `enable_reminders`, `default_reminder_time`, `date_format`, `time_format`) are reserved and not wired into the UI yet.

## 📝 Event model

The package ships with this model:

```php
namespace Developerawam\Calender\Models;

class Event extends Model
{
    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'color',
        'is_all_day',
        'location',
        'reminder_minutes',
        'organizer',
        'guest_list',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_all_day' => 'boolean',
        'guest_list' => 'array',
    ];
}
```

Available colors: `blue`, `red`, `green`, `yellow`, `purple`, `pink`, `orange`.

## 🗄️ Database schema

The `calendar_events` table contains:

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint | primary key |
| `title` | string | required |
| `description` | text | nullable |
| `start_date` | date | required |
| `end_date` | date | required |
| `start_time` | time | nullable |
| `end_time` | time | nullable |
| `color` | string | defaults to `blue` |
| `is_all_day` | boolean | defaults to `false` |
| `reminder_minutes` | integer | nullable; empty means no reminder |
| `location` | string | nullable |
| `organizer` | string | nullable |
| `guest_list` | json | nullable |
| `created_at` / `updated_at` | timestamps | |
| `deleted_at` | timestamp | soft deletes |

Indexes are added on `start_date`, `end_date`, and `(start_date, end_date)`.

## 🎨 UI customization

All styles are scoped under `.calender-app` and use CSS custom properties, so they will not clash with your application's CSS framework.

### Design tokens

Override tokens in your own stylesheet:

```css
.calender-app {
    --cal-primary: #0f766e;
    --cal-primary-hover: #115e59;
    --cal-primary-soft: #ecfdf5;
    --cal-radius: 12px;
    --cal-radius-lg: 18px;
    --cal-font: "Inter", system-ui, sans-serif;
}
```

Available tokens include `--cal-primary`, `--cal-primary-hover`, `--cal-primary-soft`, `--cal-primary-border`, `--cal-on-primary`, `--cal-danger`, `--cal-danger-solid`, `--cal-success`, `--cal-warning`, `--cal-bg`, `--cal-surface`, `--cal-surface-alt`, `--cal-surface-muted`, `--cal-weekend-bg`, `--cal-border`, `--cal-border-strong`, `--cal-text`, `--cal-text-muted`, `--cal-text-faint`, `--cal-focus`, `--cal-overlay`, `--cal-sidebar-width`, `--cal-shadow-sm`, `--cal-shadow-md`, `--cal-shadow-lg`, `--cal-radius-xs`, `--cal-radius-sm`, `--cal-radius`, `--cal-radius-lg`.

### Dark mode

Dark mode follows the operating system by default. If your host app toggles a `.dark` class on `<html>` (as Tailwind's class-based dark mode does), the calendar follows it automatically. You can also force a theme by adding `data-theme` to `.calender-app` or any ancestor:

```blade
{{-- Force dark --}}
<div data-theme="dark">
    <livewire:calendar-with-events />
</div>

{{-- Force light, even when the OS is dark --}}
<div data-theme="light">
    <livewire:calendar-with-events />
</div>
```

```css
/* Custom dark tokens */
[data-theme="dark"] .calender-app {
    --cal-primary: #38bdf8;
    --cal-bg: #020617;
    --cal-surface: #0f172a;
}
```

### Published views

Publish and edit the Blade views when you need structural changes:

```bash
php artisan vendor:publish --tag=calender-views
```

## 🧩 Custom event form

Create a Blade view and pass it to the component. The form has access to the component's public state and methods.

```blade
{{-- resources/views/forms/custom-event-form.blade.php --}}
<div class="cal-form">
    <div class="cal-field">
        <label class="cal-label" for="event-title">Event title</label>
        <input id="event-title" type="text" class="cal-input" wire:model="eventForm.title">
        @error('eventForm.title')
            <span class="cal-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="cal-field">
        <label class="cal-label" for="event-date">Date</label>
        <input id="event-date" type="date" class="cal-input" wire:model="eventForm.start_date">
        @error('eventForm.start_date')
            <span class="cal-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="cal-form-actions">
        <button type="button" class="cal-btn cal-btn--ghost" wire:click="closeEventModal">
            Cancel
        </button>
        <button type="button" class="cal-btn cal-btn--primary" wire:click="saveEvent">
            Save event
        </button>
    </div>
</div>
```

```blade
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.custom-event-form'"
/>
```

Available form data includes `eventForm.title`, `eventForm.description`, `eventForm.start_date`, `eventForm.end_date`, `eventForm.start_time`, `eventForm.end_time`, `eventForm.is_all_day`, `eventForm.location`, `eventForm.color`, `eventForm.reminder_minutes`, `eventForm.organizer`, and `eventForm.guest_list`. Component state includes `$isEditingEvent` and `$showEventModal`.

## 🔌 Events & listeners

The component dispatches these browser events:

| Event | When |
| --- | --- |
| `eventCreated` | after an event is created |
| `eventUpdated` | after an event is updated |
| `eventDeleted` | after an event is deleted |
| `dateSelected` | when a date is selected in the simple calendar |

Listen from a parent Livewire component or a Blade `@script` block:

```blade
@script
<script>
    $wire.on('eventCreated', () => {
        console.log('Event created');
    });

    $wire.on('eventUpdated', () => {
        console.log('Event updated');
    });

    $wire.on('eventDeleted', () => {
        console.log('Event deleted');
    });
</script>
@endscript
```

Or globally in your JavaScript:

```js
document.addEventListener('livewire:init', () => {
    Livewire.on('eventCreated', () => {
        console.log('Event created');
    });
});
```

## 🐛 Troubleshooting

### The calendar renders without styles

- Clear cached routes and views:

    ```bash
    php artisan route:clear
    php artisan view:clear
    ```

- Confirm the asset route exists:

    ```bash
    php artisan route:list --name=calender
    ```

- If you published the asset, check `public/vendor/calender/calender.css`.

### Events are not appearing

- Run the migrations: `php artisan migrate`
- Check the record's `start_date`/`end_date` values
- Confirm the `color` is one of the supported palette values

### Changes to published views are not visible

```bash
php artisan view:clear
```

### Custom event form is not showing

- Verify the view path passed to `customFormView`
- Make sure `useCustomForm` is `true`
- Clear the view cache

## 📱 Responsive behavior

- **Desktop**: calendar grid with a sidebar for the day's events and search results
- **Tablet**: tighter grid and sidebar spacing
- **Mobile**: stacked layout, full-width modals, touch-friendly controls

The grid uses `grid-template-columns: repeat(7, minmax(0, 1fr))` for consistent day sizing.

## ⚡ Performance tips

- Add indexes on columns you filter by (the package already indexes the date columns)
- Use date-range queries instead of loading every event
- Paginate large search result sets at the application level if needed

## 🤝 Contributing

Contributions are welcome. Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

## 📄 License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).

## 🙏 Support

For issues, questions, or feature requests, please open an issue on GitHub.

Enjoying the package? Give it a ⭐ on GitHub!
