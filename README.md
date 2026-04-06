# 📅 Calendar Package for Laravel

Build beautiful, interactive Google Calendar-like calendars in Laravel using **Livewire 4**. No heavy JavaScript frameworks — just clean, reactive components with powerful backend integration.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/developerawam/calender.svg?style=flat-square)](https://packagist.org/packages/developerawam/calender)
[![Total Downloads](https://img.shields.io/packagist/dt/developerawam/calender.svg?style=flat-square)](https://packagist.org/packages/developerawam/calender)
[![License](https://img.shields.io/packagist/l/developerawam/calender.svg?style=flat-square)](LICENSE.md)

## 📋 Requirements

- **PHP**: 7.4+ or 8.0+
- **Laravel**: 8.0+, 9.0+, 10.0+, 11.0+, 12.0+
- **Livewire**: 3.0+ or 4.0+
- **UI Framework**: Tailwind CSS 3.0+ OR Bootstrap 5.0+
- **Database**: Any supported by Laravel (SQLite, MySQL, PostgreSQL, etc.)

## 🚀 Version Info

**Current Version**: 1.0.0

- ✅ Full Livewire 4 support
- ✅ Dark mode support (both Tailwind & Bootstrap)
- ✅ Professional UI with emoji-labeled sections
- ✅ Responsive grid layout with CSS Grid
- ✅ Drag-and-drop event management
- ✅ 7 color options for events

## ✨ Features

### 📆 Interactive Calendar Components

- **Month view** with date selection and drag-and-drop events
- **Week and day view** support (configurable)
- **Real-time event management** with create, read, update, delete operations
- **Color-coded events** with customizable color palette
- **Search functionality** across all events
- **Drag-and-drop** event rescheduling
- **Multi-day event** support
- **🌙 Automatic Dark Mode** - Respects system dark mode preference

### 🎨 Beautiful UI

- Google Calendar inspired design
- Clean, modern interface with professional modals
- Mobile-friendly responsive layouts
- Emoji-enhanced interface for better visual hierarchy
- **Dual Framework Support:**
    - 🌬️ **Tailwind CSS** (default) - Modern utility-first framework with `dark:` mode support
    - 🅱️ **Bootstrap 5** - Component-based framework with CSS variable dark mode
- **Dark Mode Support:**
    - Automatic detection of system preference (`prefers-color-scheme: dark`)
    - Smooth transitions between light and dark themes
    - Both frameworks fully styled for dark mode
    - No configuration needed - works out of the box

### ⚡ Livewire 4 Powered

- Fully reactive components
- No page reloads needed
- Smooth, real-time interactions
- Built-in validation and error handling

### 🔧 Highly Customizable

- Extendable Livewire components
- Configurable form fields (show/hide specific fields)
- Custom event handlers and events
- Pluggable custom form views
- Support for custom Event models
- Theme and color customization
- Per-component custom form configuration

---

## 📦 Installation

### Step 1: Install Package

```bash
composer require developerawam/calender
```

### Step 2: Publish Assets & Migrations

```bash
# Publish migrations
php artisan vendor:publish --tag=calender-migrations

# Publish views (optional - for customization)
php artisan vendor:publish --tag=calender-views

# Publish configuration
php artisan vendor:publish --tag=calender-config
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

### Step 4: Choose UI Framework

By default, the package uses **Tailwind CSS**. To use **Bootstrap 5** instead, set in your `.env`:

```env
CALENDAR_UI_FRAMEWORK=bootstrap
```

---

## 🚀 Quick Start

### Basic Usage

In your Blade view:

```blade
<livewire:calendar-with-events />
```

### With Custom Form

Use a custom form view for a specific calendar instance:

```blade
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.custom-event-form'"
/>
```

### Multiple Calendars with Different Forms

Each calendar instance can have its own custom form:

```blade
<!-- Sales Events Calendar -->
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.sales-events'"
/>

<!-- Marketing Events Calendar -->
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.marketing-events'"
/>
```

---

## ⚙️ Configuration

### Environment Variables

```env
# UI Framework: tailwind (default) or bootstrap
CALENDAR_UI_FRAMEWORK=tailwind

# Custom Event Model (if you create your own)
CALENDAR_EVENT_MODEL=App\Models\Event
```

### Config File

Publish the configuration file:

```bash
php artisan vendor:publish --tag=calender-config
```

Configure form fields visibility in `config/calender.php`:

```php
'form_fields' => [
    'title' => true,         // Required
    'description' => true,
    'start_date' => true,    // Required
    'end_date' => true,      // Required
    'start_time' => true,
    'end_time' => true,
    'is_all_day' => true,
    'location' => true,
    'color' => true,
    'reminder_minutes' => false,  // Disabled by default
    'organizer' => false,         // Disabled by default
    'guest_list' => false,        // Disabled by default
],
```

---

## 📝 Event Model

The package includes a built-in Event model with these fields:

```php
class Event extends Model
{
    protected $fillable = [
        'title',               // string, required
        'description',         // text, nullable
        'start_date',         // date, required
        'end_date',           // date, required
        'start_time',         // time, nullable
        'end_time',           // time, nullable
        'color',              // string (blue, red, green, yellow, purple, pink, orange)
        'is_all_day',         // boolean
        'location',           // string, nullable
        'reminder_minutes',   // integer, nullable
        'organizer',          // string, nullable
        'guest_list',         // text, nullable
    ];
}
```

### Using a Custom Event Model

1. Create your own Event model in `app/Models/Event.php`
2. Implement the same methods as the package's Event model
3. Set in `.env`:

```env
CALENDAR_EVENT_MODEL=App\Models\Event
```

---

## 🎨 UI Customization

### Tailwind CSS (Default)

The calendar uses Tailwind CSS classes. Customize by:

1. Modifying published views in `resources/views/vendor/calender/`
2. Override Tailwind colors in your `tailwind.config.js`

### Bootstrap 5

Switch to Bootstrap in `.env`:

```env
CALENDAR_UI_FRAMEWORK=bootstrap
```

Then customize:

1. CSS variables in your `resources/css/app.css`
2. Published views in `resources/views/vendor/calender/`

### Color Customization

Available colors: `blue`, `red`, `green`, `yellow`, `purple`, `pink`, `orange`

Default color:

```php
// config/calender.php
'default_event_color' => 'blue',
```

### 🌙 Dark Mode Support

The calendar automatically detects and respects your system's dark mode preference. No configuration needed!

**Features:**

- **Automatic Detection** - Uses `prefers-color-scheme: dark` media query
- **Both Frameworks** - Works seamlessly with Tailwind CSS and Bootstrap 5
- **Complete Styling** - All elements (calendar cells, modals, forms, buttons) styled for dark mode
- **Smooth Transitions** - Professional appearance in both light and dark modes

**Technical Implementation:**

For **Tailwind CSS** (default):

- Dark mode utilities added with `dark:` prefix
- All form inputs, modals, and buttons have dark variants
- Colors maintain consistency with light mode

For **Bootstrap 5**:

- Root wrapper uses `data-bs-theme="auto"` for auto detection
- CSS media queries override Bootstrap's color scheme
- Form controls and components properly styled in dark mode

**User Experience:**

- When your OS is set to dark mode, the calendar automatically switches
- When you switch your OS preference, the calendar updates in real-time
- No manual toggle button needed - follows system settings

---

## 🎯 Features in Detail

### Calendar Views

- **Month View** (Default) - Full month calendar grid
- **Week View** (Configurable) - 7-day week view
- **Day View** (Configurable) - Single day events

### Event Management

#### Create Events

- Click a date to create an event
- Auto-filled with selected date
- Professional modal with emoji-labeled form sections
- Real-time validation with helpful error messages

#### View Events

- Click event to see professional event details modal
- Color-coded header bar matching event color
- Organized sections: Date & Time, Description, Location, Guests, Organizer
- Color badge showing event category
- Timestamp information (created and last updated)

#### Edit Events

- Click "Edit" button from event details modal
- Professional form with organized sections:
    - 📌 **Basic Information** - Event title
    - 📅 **Date & Time** - Start/end dates, times, all-day toggle
    - ✨ **Event Details** - Location, description, color, reminders
    - 👥 **Guests & Organizer** - Attendees and organizer info (optional)
- All fields are editable
- Supports dragging events to new dates
- Changes saved in real-time

#### Delete Events

- Click "Delete" button with confirmation dialog
- Prevents accidental deletion
- Immediate feedback

### Search

- Global search across all events
- Searches: title, description, location
- Real-time results as you type

### Advanced Features

#### Drag & Drop

- Drag events to new dates with smooth animations
- Automatic date recalculation when dropped
- Preserves event duration for multi-day events
- Visual feedback with drag-over highlighting
- Grid-based layout ensures proper alignment

#### All-Day Events

- Toggle "All Day" flag in event form
- Time fields auto-hide for all-day events
- Better visual distinction in calendar view
- Prevents scheduling time for all-day events

#### Reminders

- Set reminder time in minutes before event
- Customizable per event (if enabled in config)
- Optional field controlled by configuration

#### Multi-Day Events

- Events spanning multiple days display properly
- Automatic duration calculation
- Drag across dates to extend duration
- Proper visual rendering in calendar grid

#### Event Search

- Global search across all events
- Searches: title, description, location, organizer
- Real-time results filtering
- Quick access to specific events without date navigation

---

## 📋 Creating Custom Forms

### Default Form Structure

By default, the package provides a professional form with organized sections:

**Modal Organization:**

- 📌 **Basic Information** - Event title (required)
- 📅 **Date & Time** - Start/end dates, times, all-day toggle
- ✨ **Event Details** - Location, description, color picker, reminders
- 👥 **Guests & Organizer** - Organizer and guest list (optional fields)

**Form Features:**

- Emoji-labeled sections for visual hierarchy
- Real-time validation feedback
- Dark mode compatible
- Responsive design across all screen sizes
- Error messages clearly displayed
- Smooth modal transitions

### Default vs Custom Forms

The package provides two form options:

**Using Default Form (Recommended):**

- Professional pre-built form with organized sections
- Emoji labels for better visual hierarchy
- Real-time validation
- Dark mode support
- Responsive design
- No additional setup needed

**When to Use Custom Form:**

- Need specific field arrangement
- Want to add extra validation logic
- Require specialized form styling
- Need to integrate with external systems

To use a custom form for specific needs:

### Step 1: Create Custom Form View

Create `resources/views/forms/custom-event-form.blade.php`:

```blade
<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Event Title</label>
        <input wire:model="eventForm.title" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md">
        @error('eventForm.title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Date</label>
        <input wire:model="eventForm.start_date" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-md">
    </div>

    <div class="flex gap-2">
        <button wire:click="saveEvent" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Save
        </button>
        <button wire:click="closeEventModal" class="px-4 py-2 bg-gray-300 text-gray-900 rounded-md hover:bg-gray-400">
            Cancel
        </button>
    </div>
</div>
```

### Step 2: Use Custom Form in Component

```blade
<livewire:calendar-with-events
    :useCustomForm="true"
    :customFormView="'forms.custom-event-form'"
/>
```

### Available Form Data

Your custom form has access to:

```blade
<!-- Current form data -->
{{ $eventForm['title'] }}
{{ $eventForm['start_date'] }}
{{ $eventForm['end_date'] }}
{{ $eventForm['start_time'] }}
{{ $eventForm['end_time'] }}
{{ $eventForm['description'] }}
{{ $eventForm['location'] }}
{{ $eventForm['color'] }}
{{ $eventForm['is_all_day'] }}

<!-- Component state -->
{{ $isEditingEvent }}
{{ $showEventModal }}

<!-- Available colors -->
@foreach(['blue', 'red', 'green', 'yellow', 'purple', 'pink', 'orange'] as $color)
    <!-- Use color in your form -->
@endforeach
```

---

## 🔌 Events & Listeners

The package dispatches Livewire events for key actions. Listen to them:

```javascript
// resources/js/app.js
document.addEventListener("livewire:navigate", () => {
    Livewire.listen("eventCreated", (eventData) => {
        console.log("Event created:", eventData);
        // Handle event creation
    });

    Livewire.listen("eventUpdated", (eventData) => {
        console.log("Event updated:", eventData);
        // Handle event update
    });

    Livewire.listen("eventDeleted", (eventData) => {
        console.log("Event deleted:", eventData);
        // Handle event deletion
    });
});
```

---

## 🗄️ Database Schema

The package creates the `events` table with:

```sql
CREATE TABLE events (
    id BIGINT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    color VARCHAR(50),
    is_all_day BOOLEAN DEFAULT 0,
    location VARCHAR(255),
    reminder_minutes INT,
    organizer VARCHAR(255),
    guest_list LONGTEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
);
```

---

## 🐛 Troubleshooting

### Calendar Not Showing

- Ensure migrations are run: `php artisan migrate`
- Check Livewire is installed: `composer require livewire/livewire`
- Verify UI framework assets are loaded

### Events Not Appearing

- Check database has events: `php artisan tinker` → `Event::all()`
- Verify event dates are valid: `start_date <= end_date`
- Check colors match available palette

### Custom Form Not Showing

- Verify view path is correct: `php artisan view:cache --clear`
- Check syntax in custom form view
- Ensure Blade directives are properly closed

### Styling Issues

- Clear Tailwind/Bootstrap CSS cache
- Run `npm run build` or `npm run dev`
- Check CSS framework dependencies

---

## 📱 Responsive Design

The calendar is fully responsive with a professional layout:

### Desktop (1024px+)

- Full month view calendar grid (7 columns × 6 rows)
- Sidebar with event list and search
- Optimized spacing for event display
- Professional modals and forms

### Tablet (768px-1023px)

- Adjusted grid layout for smaller screens
- Responsive sidebar placement
- Touch-friendly event interactions
- Optimized modal sizing

### Mobile (< 768px)

- Single-column stacked layout
- Grid adjusted for narrow screens
- Full-width modals and forms
- Touch-optimized buttons and controls
- Optimized event cell heights

**Grid Implementation:**

- Uses CSS Grid for perfect 7-column layout: `grid-template-columns: repeat(7, minmax(0, 1fr))`
- Consistent cell sizing regardless of content
- Event text ellipsis with proper overflow handling
- Maintains responsive behavior across all breakpoints

---

## 🌙 Dark Mode Developer Guide

### How It Works

**Tailwind CSS Implementation:**

```css
/* Uses Tailwind's dark: prefix utilities */
<div class="bg-white dark:bg-slate-800 text-gray-900 dark:text-white">
    Calendar content
</div>
```

**Bootstrap Implementation:**

```html
<!-- Root wrapper with auto dark mode detection -->
<div data-bs-theme="auto">
    <!-- Calendar content -->
</div>

<!-- CSS media query with attribute selector -->
@media (prefers-color-scheme: dark) { [data-bs-theme="auto"] .calendar-day {
background-color: #212529 !important; color: #e9ecef !important; } }
```

### Customizing Dark Mode Colors

**For Tailwind CSS:**
Modify your `tailwind.config.js`:

```js
module.exports = {
    darkMode: "media", // Uses prefers-color-scheme
    theme: {
        extend: {
            colors: {
                slate: {
                    800: "#your-color",
                    900: "#your-color",
                },
            },
        },
    },
};
```

**For Bootstrap:**
Override in `resources/css/app.css`:

```css
@media (prefers-color-scheme: dark) {
    [data-bs-theme="auto"] {
        --bs-body-bg: #your-dark-bg;
        --bs-body-color: #your-light-text;
    }
}
```

---

1. **Pagination**: For 1000+ events, implement date range filtering
2. **Caching**: Cache recurring events
3. **Lazy Loading**: Use Livewire's lazy directive for large lists
4. **Indexing**: Add database indexes to `start_date`, `end_date`, `title`

```sql
ALTER TABLE events ADD INDEX idx_start_date (start_date);
ALTER TABLE events ADD INDEX idx_end_date (end_date);
ALTER TABLE events ADD INDEX idx_title (title);
```

---

## 🤝 Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

---

## 📄 License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).

---

## 🙏 Support

For issues, questions, or feature requests, please open an issue on GitHub.

Enjoying the package? Give it a ⭐ on GitHub!
