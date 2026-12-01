@php
    $colorPalette = [
        'blue' => '#3b82f6',
        'red' => '#ef4444',
        'green' => '#10b981',
        'yellow' => '#f59e0b',
        'purple' => '#a855f7',
        'pink' => '#ec4899',
        'orange' => '#f97316',
    ];

    $swatchInk = [
        'green' => '#052e16',
        'yellow' => '#111827',
        'orange' => '#431407',
    ];
@endphp

<div class="calender-app">
    <div class="cal-toasts" aria-live="polite" aria-atomic="true">
        @if (session()->has('success'))
            <div class="cal-toast cal-toast--success" x-data="{ show: true }" x-show="show"
                x-init="setTimeout(() => show = false, 4500)" x-transition.opacity.duration.200ms role="status">
                <span class="cal-toast-icon">
                    @include('calender::livewire.partials.icon', ['name' => 'check'])
                </span>
                <span class="cal-toast-message">{{ session('success') }}</span>
                <button type="button" class="cal-toast-close" @click="show = false" aria-label="Dismiss message">
                    @include('calender::livewire.partials.icon', ['name' => 'x'])
                </button>
            </div>
        @endif

        @if (session()->has('error') && !$showEventModal && !$showViewModal && !$showDeleteModal)
            <div class="cal-toast cal-toast--error" x-data="{ show: true }" x-show="show"
                x-init="setTimeout(() => show = false, 5500)" x-transition.opacity.duration.200ms role="alert">
                <span class="cal-toast-icon">
                    @include('calender::livewire.partials.icon', ['name' => 'alert-circle'])
                </span>
                <span class="cal-toast-message">{{ session('error') }}</span>
                <button type="button" class="cal-toast-close" @click="show = false" aria-label="Dismiss message">
                    @include('calender::livewire.partials.icon', ['name' => 'x'])
                </button>
            </div>
        @endif
    </div>

    <div class="cal-layout">
        <!-- ============================ MAIN CALENDAR ============================ -->
        <section class="cal-main">
            <div class="cal-card">
                <header class="cal-head">
                    <div class="cal-toolbar">
                        <div class="cal-toolbar-title">
                            <h2 class="cal-title">{{ $monthYear }}</h2>
                            <p class="cal-subtitle">
                                @if (count($events) > 0)
                                    {{ count($events) }}
                                    {{ \Illuminate\Support\Str::plural('event', count($events)) }} this month
                                @else
                                    No events this month
                                @endif
                            </p>
                        </div>

                        <div class="cal-toolbar-controls">
                            <div class="cal-select-group">
                                <div class="cal-select-wrap">
                                    <select class="cal-select cal-select--compact"
                                        wire:change="updateMonth($event.target.value)" aria-label="Month">
                                        @foreach ($months as $monthNum => $monthName)
                                            <option value="{{ $monthNum }}"
                                                {{ $month == $monthNum ? 'selected' : '' }}>
                                                {{ $monthName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="cal-select-wrap">
                                    <select class="cal-select cal-select--compact"
                                        wire:change="updateYear($event.target.value)" aria-label="Year">
                                        @foreach ($availableYears as $yearOption)
                                            <option value="{{ $yearOption }}"
                                                {{ $year == $yearOption ? 'selected' : '' }}>
                                                {{ $yearOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="cal-nav">
                                <button type="button" class="cal-btn cal-btn--ghost" wire:click="today">
                                    Today
                                </button>
                                <button type="button" class="cal-btn cal-btn--icon" wire:click="previousMonth"
                                    title="Previous month" aria-label="Previous month">
                                    @include('calender::livewire.partials.icon', ['name' => 'chevron-left'])
                                </button>
                                <button type="button" class="cal-btn cal-btn--icon" wire:click="nextMonth"
                                    title="Next month" aria-label="Next month">
                                    @include('calender::livewire.partials.icon', ['name' => 'chevron-right'])
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <div class="cal-body">
                    <div class="cal-weekdays">
                        @foreach ($dayNames as $dayName)
                            <div class="cal-weekday {{ $loop->first || $loop->last ? 'is-weekend' : '' }}">
                                {{ $dayName }}
                            </div>
                        @endforeach
                    </div>

                    <div class="cal-grid">
                        @foreach ($calendarGrid as $week)
                            <div class="cal-week">
                                @foreach ($week as $day)
                                    @php
                                        $dateString = $day['date']->format('Y-m-d');
                                        $dayEventsForDate = collect($events)
                                            ->filter(function ($event) use ($dateString) {
                                                $startDate = \Carbon\Carbon::parse($event['start_date'])->toDateString();
                                                $endDate = \Carbon\Carbon::parse($event['end_date'])->toDateString();

                                                return $startDate <= $dateString && $endDate >= $dateString;
                                            })
                                            ->values();
                                        $eventCount = $dayEventsForDate->count();
                                        $isWeekend = $loop->first || $loop->last;
                                    @endphp

                                    <div class="cal-day {{ $day['isCurrentMonth'] ? '' : 'is-outside' }} {{ $day['isToday'] ? 'is-today' : '' }} {{ $selectedDate === $dateString ? 'is-selected' : '' }} {{ $isWeekend ? 'is-weekend' : '' }}"
                                        wire:key="cal-day-{{ $dateString }}"
                                        wire:click="selectDate('{{ $dateString }}')" role="button" tabindex="0"
                                        aria-label="{{ $day['date']->format('l, F j, Y') }}{{ $eventCount > 0 ? ', '.$eventCount.' '.($eventCount === 1 ? 'event' : 'events') : '' }}"
                                        aria-pressed="{{ $selectedDate === $dateString ? 'true' : 'false' }}"
                                        @keydown.enter.prevent="$wire.call('selectDate', '{{ $dateString }}')"
                                        @keydown.space.prevent="$wire.call('selectDate', '{{ $dateString }}')"
                                        @dragover.prevent="$el.classList.add('is-drag-over')"
                                        @dragleave="$el.classList.remove('is-drag-over')"
                                        @drop.prevent="
                                            $el.classList.remove('is-drag-over');
                                            const eventId = $event.dataTransfer.getData('eventId');
                                            if (eventId) {
                                                $wire.call('dropEventOnDate', parseInt(eventId), '{{ $dateString }}');
                                            }
                                        ">
                                        <div class="cal-day-head">
                                            <span class="cal-day-num">{{ $day['date']->day }}</span>

                                            @if ($eventCount > 0)
                                                <span class="cal-day-count" aria-hidden="true">
                                                    {{ $eventCount }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="cal-day-events" @keydown.stop>
                                            @foreach ($dayEventsForDate->take(2) as $event)
                                                <button type="button" class="cal-chip"
                                                    wire:key="cal-chip-{{ $event['id'] }}-{{ $dateString }}"
                                                    style="--cal-chip-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                                    title="{{ $event['title'] }}" draggable="true"
                                                    wire:click.stop="viewEvent({{ $event['id'] }})"
                                                    aria-label="View {{ $event['title'] }}"
                                                    @dragstart="
                                                        $event.dataTransfer.effectAllowed = 'move';
                                                        $event.dataTransfer.setData('eventId', '{{ $event['id'] }}');
                                                        $el.style.opacity = '0.5';
                                                    "
                                                    @dragend="$el.style.opacity = '1'">
                                                    @if (!$event['is_all_day'] && !empty($event['start_time']))
                                                        <span class="cal-chip-time">
                                                            {{ \Carbon\Carbon::parse($event['start_time'])->format('H:i') }}
                                                        </span>
                                                    @endif
                                                    <span class="cal-chip-title">{{ $event['title'] }}</span>
                                                </button>
                                            @endforeach

                                            @if ($eventCount > 2)
                                                <button type="button" class="cal-chip cal-chip--more"
                                                    wire:click.stop="selectDate('{{ $dateString }}')">
                                                    +{{ $eventCount - 2 }} more
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================ SIDEBAR ============================== -->
        <aside class="cal-side">
            <div class="cal-card cal-side-card">
                <div class="cal-side-head">
                    <div class="cal-side-heading">
                        <h3 class="cal-side-title">
                            @if (!empty($searchQuery))
                                Search results
                            @elseif ($selectedDate)
                                {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}
                            @else
                                Select a date
                            @endif
                        </h3>
                        <p class="cal-subtitle">
                            @if (!empty($searchQuery))
                                Across all events
                            @elseif ($selectedDate)
                                Events on this day
                            @else
                                Pick a date to see its events
                            @endif
                        </p>
                    </div>

                    @if ($selectedDate)
                        <button type="button" class="cal-btn cal-btn--primary cal-btn--sm" wire:click="openNewEvent">
                            @include('calender::livewire.partials.icon', ['name' => 'plus'])
                            <span>New event</span>
                        </button>
                    @endif
                </div>

                <div class="cal-search" wire:loading.class="is-searching" wire:target="searchQuery">
                    <span class="cal-search-icon">
                        @include('calender::livewire.partials.icon', ['name' => 'search'])
                    </span>
                    <input type="search" class="cal-input" wire:model.live.debounce.300ms="searchQuery"
                        placeholder="Search events..." aria-label="Search events" autocomplete="off">
                    @if (!empty($searchQuery))
                        <button type="button" class="cal-search-clear" wire:click="clearSearch"
                            aria-label="Clear search">
                            @include('calender::livewire.partials.icon', ['name' => 'x'])
                        </button>
                    @endif
                </div>

                <div class="cal-list">
                    @if (!empty($searchQuery))
                        <div class="cal-list-head">Matches ({{ count($searchResults) }})</div>

                        @forelse ($searchResults as $event)
                            <div class="cal-item" style="--cal-item-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                wire:key="search-event-{{ $event['id'] }}" role="button" tabindex="0"
                                wire:click="viewEvent({{ $event['id'] }})"
                                @keydown.enter.prevent="$wire.call('viewEvent', {{ $event['id'] }})"
                                @keydown.space.prevent="$wire.call('viewEvent', {{ $event['id'] }})"
                                aria-label="View {{ $event['title'] }}">
                                <div class="cal-item-main">
                                    <div class="cal-item-title-row">
                                        <span class="cal-item-title">{{ $event['title'] }}</span>
                                        <span class="cal-badge">
                                            <span class="cal-dot"
                                                style="--cal-dot-color: {{ $event['display_color'] ?? '#3b82f6' }};"></span>
                                            {{ ucfirst($event['color'] ?? 'blue') }}
                                        </span>
                                    </div>
                                    <div class="cal-item-meta">
                                        @include('calender::livewire.partials.icon', ['name' => 'calendar'])
                                        {{ \Carbon\Carbon::parse($event['start_date'])->format('M d, Y') }}
                                        @if (
                                            \Carbon\Carbon::parse($event['start_date'])->format('Y-m-d') !==
                                                \Carbon\Carbon::parse($event['end_date'])->format('Y-m-d'))
                                            @include('calender::livewire.partials.icon', ['name' => 'arrow-right'])
                                            {{ \Carbon\Carbon::parse($event['end_date'])->format('M d, Y') }}
                                        @endif
                                    </div>
                                    @if (!empty($event['location']))
                                        <div class="cal-item-meta">
                                            @include('calender::livewire.partials.icon', ['name' => 'map-pin'])
                                            {{ $event['location'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="cal-item-actions" @keydown.stop>
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="viewEvent({{ $event['id'] }})" title="View details"
                                        aria-label="View {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'eye'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="editEvent({{ $event['id'] }})" title="Edit event"
                                        aria-label="Edit {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'edit'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--danger cal-btn--icon"
                                        wire:click.stop="confirmDelete({{ $event['id'] }})" title="Delete event"
                                        aria-label="Delete {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'trash'])
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="cal-empty">
                                <span class="cal-empty-icon">
                                    @include('calender::livewire.partials.icon', ['name' => 'search'])
                                </span>
                                <p>No events match your search.</p>
                            </div>
                        @endforelse
                    @else
                        @if (count($dayEvents) > 0)
                            <div class="cal-list-head">Events ({{ count($dayEvents) }})</div>
                        @endif

                        @forelse ($dayEvents as $event)
                            <div class="cal-item" style="--cal-item-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                wire:key="day-event-{{ $event['id'] }}" role="button" tabindex="0"
                                wire:click="viewEvent({{ $event['id'] }})"
                                @keydown.enter.prevent="$wire.call('viewEvent', {{ $event['id'] }})"
                                @keydown.space.prevent="$wire.call('viewEvent', {{ $event['id'] }})"
                                aria-label="View {{ $event['title'] }}">
                                <div class="cal-item-main">
                                    <div class="cal-item-title-row">
                                        <span class="cal-item-title">{{ $event['title'] }}</span>
                                        @if (!empty($event['is_all_day']))
                                            <span class="cal-badge cal-badge--muted">All day</span>
                                        @endif
                                    </div>
                                    <div class="cal-item-meta">
                                        @include('calender::livewire.partials.icon', ['name' => 'clock'])
                                        @if (!empty($event['is_all_day']))
                                            All day
                                        @else
                                            {{ !empty($event['start_time']) ? \Carbon\Carbon::parse($event['start_time'])->format('H:i') : '—' }}
                                            –
                                            {{ !empty($event['end_time']) ? \Carbon\Carbon::parse($event['end_time'])->format('H:i') : '—' }}
                                        @endif
                                    </div>
                                    @if (!empty($event['location']))
                                        <div class="cal-item-meta">
                                            @include('calender::livewire.partials.icon', ['name' => 'map-pin'])
                                            {{ $event['location'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="cal-item-actions" @keydown.stop>
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="viewEvent({{ $event['id'] }})" title="View details"
                                        aria-label="View {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'eye'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="editEvent({{ $event['id'] }})" title="Edit event"
                                        aria-label="Edit {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'edit'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--danger cal-btn--icon"
                                        wire:click.stop="confirmDelete({{ $event['id'] }})" title="Delete event"
                                        aria-label="Delete {{ $event['title'] }}">
                                        @include('calender::livewire.partials.icon', ['name' => 'trash'])
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="cal-empty">
                                <span class="cal-empty-icon">
                                    @include('calender::livewire.partials.icon', ['name' => 'inbox'])
                                </span>
                                <p>
                                    {{ $selectedDate ? 'No events scheduled for this day.' : 'Select a date to see its events.' }}
                                </p>
                                @if ($selectedDate)
                                    <button type="button" class="cal-btn cal-btn--primary cal-btn--sm"
                                        wire:click="openNewEvent">
                                        @include('calender::livewire.partials.icon', ['name' => 'plus'])
                                        Create event
                                    </button>
                                @endif
                            </div>
                        @endforelse
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <!-- ============================ CREATE / EDIT MODAL ======================= -->
    @if ($showEventModal)
        <div class="cal-modal-backdrop"></div>
        <div class="cal-modal-layer" x-data @keydown.escape.window="$wire.closeEventModal()"
            @click.self="$wire.closeEventModal()">
            <div class="cal-modal cal-modal--form" role="dialog" aria-modal="true"
                aria-labelledby="cal-event-modal-title">
                <div class="cal-modal-head">
                    <div>
                        <h3 id="cal-event-modal-title" class="cal-modal-title">
                            {{ $isEditingEvent ? 'Update event' : 'Create event' }}
                        </h3>
                        <p class="cal-modal-subtitle">
                            {{ $isEditingEvent ? 'Update the details below.' : 'Fill in the details below.' }}
                        </p>
                    </div>
                    <button type="button" class="cal-close" wire:click="closeEventModal" aria-label="Close dialog">
                        @include('calender::livewire.partials.icon', ['name' => 'x'])
                    </button>
                </div>

                <form wire:submit="saveEvent" class="cal-form">
                    <div class="cal-modal-body">
                        @if (session()->has('error'))
                            <div class="cal-alert cal-alert--error cal-alert--spaced">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if ($useCustomForm && $customFormView)
                            @include($customFormView)
                        @else
                            <!-- Basic information -->
                            @if ($formFields['title'] ?? true)
                                <div class="cal-section">
                                    <h4 class="cal-section-title">Basic information</h4>
                                    <label class="cal-field">
                                        <span class="cal-label">
                                            Event title <span class="cal-required" aria-hidden="true">*</span>
                                        </span>
                                        <input type="text" class="cal-input" wire:model="eventForm.title"
                                            placeholder="Enter event title" required autofocus>
                                    </label>
                                    @error('eventForm.title')
                                        <span class="cal-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

                            <!-- Date & time -->
                            @if (
                                ($formFields['start_date'] ?? true) ||
                                    ($formFields['end_date'] ?? true) ||
                                    ($formFields['start_time'] ?? true) ||
                                    ($formFields['end_time'] ?? true) ||
                                    ($formFields['is_all_day'] ?? true))
                                <div class="cal-section">
                                    <h4 class="cal-section-title">Date &amp; time</h4>

                                    @if (($formFields['start_date'] ?? true) || ($formFields['end_date'] ?? true))
                                        <div class="cal-grid-2">
                                            @if ($formFields['start_date'] ?? true)
                                                <label class="cal-field">
                                                    <span class="cal-label">
                                                        Start date <span class="cal-required"
                                                            aria-hidden="true">*</span>
                                                    </span>
                                                    <input type="date" class="cal-input"
                                                        wire:model="eventForm.start_date" required>
                                                    @error('eventForm.start_date')
                                                        <span class="cal-error">{{ $message }}</span>
                                                    @enderror
                                                </label>
                                            @endif

                                            @if ($formFields['end_date'] ?? true)
                                                <label class="cal-field">
                                                    <span class="cal-label">
                                                        End date <span class="cal-required"
                                                            aria-hidden="true">*</span>
                                                    </span>
                                                    <input type="date" class="cal-input"
                                                        wire:model="eventForm.end_date" required>
                                                    @error('eventForm.end_date')
                                                        <span class="cal-error">{{ $message }}</span>
                                                    @enderror
                                                </label>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($formFields['is_all_day'] ?? true)
                                        <label class="cal-check">
                                            <input type="checkbox" wire:model.live="eventForm.is_all_day">
                                            <span>All day event</span>
                                        </label>
                                    @endif

                                    @if (
                                        (($formFields['start_time'] ?? true) || ($formFields['end_time'] ?? true)) &&
                                            !($eventForm['is_all_day'] ?? false))
                                        <div class="cal-grid-2">
                                            @if ($formFields['start_time'] ?? true)
                                                <label class="cal-field">
                                                    <span class="cal-label">Start time</span>
                                                    <input type="time" class="cal-input"
                                                        wire:model="eventForm.start_time">
                                                </label>
                                            @endif

                                            @if ($formFields['end_time'] ?? true)
                                                <label class="cal-field">
                                                    <span class="cal-label">End time</span>
                                                    <input type="time" class="cal-input"
                                                        wire:model="eventForm.end_time">
                                                </label>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Details -->
                            @if (
                                ($formFields['location'] ?? true) ||
                                    ($formFields['description'] ?? true) ||
                                    ($formFields['color'] ?? true) ||
                                    ($formFields['reminder_minutes'] ?? false))
                                <div class="cal-section">
                                    <h4 class="cal-section-title">Event details</h4>

                                    @if ($formFields['location'] ?? true)
                                        <label class="cal-field">
                                            <span class="cal-label">Location</span>
                                            <input type="text" class="cal-input" wire:model="eventForm.location"
                                                placeholder="Enter location">
                                        </label>
                                    @endif

                                    @if ($formFields['description'] ?? true)
                                        <label class="cal-field">
                                            <span class="cal-label">Description</span>
                                            <textarea class="cal-textarea" wire:model="eventForm.description" rows="3"
                                                placeholder="Add event details..."></textarea>
                                        </label>
                                    @endif

                                    @if ($formFields['color'] ?? true)
                                        <div class="cal-field">
                                            <span class="cal-label">Color</span>
                                            <div class="cal-color-grid" role="group" aria-label="Event color">
                                                @foreach ($colorOptions as $color)
                                                    <button type="button"
                                                        class="cal-swatch {{ ($eventForm['color'] ?? 'blue') === $color ? 'is-active' : '' }}"
                                                        style="--cal-swatch-color: {{ $colorPalette[$color] ?? '#3b82f6' }}; --cal-swatch-ink: {{ $swatchInk[$color] ?? '#ffffff' }};"
                                                        wire:click="$set('eventForm.color', '{{ $color }}')"
                                                        title="{{ ucfirst($color) }}"
                                                        aria-label="{{ ucfirst($color) }}"
                                                        aria-pressed="{{ ($eventForm['color'] ?? 'blue') === $color ? 'true' : 'false' }}">
                                                        @if (($eventForm['color'] ?? 'blue') === $color)
                                                            @include('calender::livewire.partials.icon', ['name' => 'check'])
                                                        @endif
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if ($formFields['reminder_minutes'] ?? false)
                                        <label class="cal-field">
                                            <span class="cal-label">Reminder (minutes before)</span>
                                            <input type="number" class="cal-input" min="0"
                                                wire:model="eventForm.reminder_minutes" placeholder="15">
                                        </label>
                                    @endif
                                </div>
                            @endif

                            <!-- Guests & organizer -->
                            @if (($formFields['organizer'] ?? false) || ($formFields['guest_list'] ?? false))
                                <div class="cal-section">
                                    <h4 class="cal-section-title">Guests &amp; organizer</h4>

                                    @if ($formFields['organizer'] ?? false)
                                        <label class="cal-field">
                                            <span class="cal-label">Organizer</span>
                                            <input type="text" class="cal-input" wire:model="eventForm.organizer"
                                                placeholder="Organizer name">
                                        </label>
                                    @endif

                                    @if ($formFields['guest_list'] ?? false)
                                        <label class="cal-field">
                                            <span class="cal-label">Guest list</span>
                                            <textarea class="cal-textarea" wire:model="eventForm.guest_list" rows="2"
                                                placeholder="Guest emails, comma separated"></textarea>
                                        </label>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="cal-modal-foot">
                        <button type="button" class="cal-btn" wire:click="closeEventModal"
                            wire:loading.attr="disabled" wire:target="saveEvent">
                            Cancel
                        </button>
                        <button type="submit" class="cal-btn cal-btn--primary" wire:loading.attr="disabled"
                            wire:target="saveEvent">
                            <span wire:loading.remove wire:target="saveEvent">
                                {{ $isEditingEvent ? 'Update event' : 'Create event' }}
                            </span>
                            <span wire:loading wire:target="saveEvent">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- =============================== VIEW MODAL ============================= -->
    @if ($showViewModal && $viewingEventId && !$showDeleteModal)
        @php
            $viewingEvent = \Developerawam\Calender\Models\Event::find($viewingEventId);
        @endphp

        @if ($viewingEvent)
            <div class="cal-modal-backdrop"></div>
            <div class="cal-modal-layer" x-data @keydown.escape.window="$wire.closeViewModal()"
                @click.self="$wire.closeViewModal()">
                <div class="cal-modal cal-modal--detail" role="dialog" aria-modal="true"
                    aria-labelledby="cal-detail-title"
                    style="--cal-detail-color: {{ $viewingEvent->getDisplayColor() }};">
                    <div class="cal-detail-accent"></div>

                    <div class="cal-detail-head">
                        <div class="cal-detail-heading">
                            <div class="cal-detail-title-row">
                                <h3 id="cal-detail-title" class="cal-detail-title">{{ $viewingEvent->title }}</h3>
                                <span class="cal-badge">
                                    <span class="cal-dot"
                                        style="--cal-dot-color: {{ $viewingEvent->getDisplayColor() }};"></span>
                                    {{ ucfirst($viewingEvent->color ?? 'blue') }}
                                </span>
                            </div>

                            <p class="cal-detail-summary">
                                @include('calender::livewire.partials.icon', ['name' => 'calendar'])
                                <span>
                                    {{ \Carbon\Carbon::parse($viewingEvent->start_date)->format('M j, Y') }}
                                    @if (
                                        \Carbon\Carbon::parse($viewingEvent->start_date)->format('Y-m-d') !==
                                            \Carbon\Carbon::parse($viewingEvent->end_date)->format('Y-m-d'))
                                        – {{ \Carbon\Carbon::parse($viewingEvent->end_date)->format('M j, Y') }}
                                    @endif
                                    @if (!$viewingEvent->is_all_day && $viewingEvent->start_time)
                                        · {{ \Carbon\Carbon::parse($viewingEvent->start_time)->format('H:i') }}
                                        @if ($viewingEvent->end_time)
                                            – {{ \Carbon\Carbon::parse($viewingEvent->end_time)->format('H:i') }}
                                        @endif
                                    @elseif ($viewingEvent->is_all_day)
                                        · All day
                                    @endif
                                </span>
                            </p>
                        </div>

                        <button type="button" class="cal-close" wire:click="closeViewModal"
                            aria-label="Close dialog">
                            @include('calender::livewire.partials.icon', ['name' => 'x'])
                        </button>
                    </div>

                    <div class="cal-modal-body">
                        <div class="cal-section">
                            <h4 class="cal-section-title">Date &amp; time</h4>

                            <div class="cal-detail-block">
                                @if ($viewingEvent->is_all_day)
                                    <span class="cal-badge cal-badge--muted">All day event</span>
                                @endif

                                <div class="cal-grid-2">
                                    <div>
                                        <p class="cal-detail-label">Start</p>
                                        <p class="cal-detail-value">
                                            {{ \Carbon\Carbon::parse($viewingEvent->start_date)->format('M d, Y') }}
                                        </p>
                                        @if (!$viewingEvent->is_all_day && $viewingEvent->start_time)
                                            <p class="cal-item-meta" style="margin-top: 2px;">
                                                @include('calender::livewire.partials.icon', ['name' => 'clock'])
                                                {{ \Carbon\Carbon::parse($viewingEvent->start_time)->format('H:i') }}
                                            </p>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="cal-detail-label">End</p>
                                        <p class="cal-detail-value">
                                            {{ \Carbon\Carbon::parse($viewingEvent->end_date)->format('M d, Y') }}
                                        </p>
                                        @if (!$viewingEvent->is_all_day && $viewingEvent->end_time)
                                            <p class="cal-item-meta" style="margin-top: 2px;">
                                                @include('calender::livewire.partials.icon', ['name' => 'clock'])
                                                {{ \Carbon\Carbon::parse($viewingEvent->end_time)->format('H:i') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if (
                                    \Carbon\Carbon::parse($viewingEvent->start_date)->format('Y-m-d') !==
                                        \Carbon\Carbon::parse($viewingEvent->end_date)->format('Y-m-d'))
                                    <p class="cal-item-meta" style="margin-top: 10px;">
                                        @include('calender::livewire.partials.icon', ['name' => 'calendar'])
                                        {{ \Carbon\Carbon::parse($viewingEvent->start_date)->diffInDays(\Carbon\Carbon::parse($viewingEvent->end_date)) + 1 }}
                                        days
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if (
                            $viewingEvent->location ||
                                $viewingEvent->description ||
                                $viewingEvent->reminder_minutes ||
                                $viewingEvent->organizer ||
                                $viewingEvent->guest_list)
                            <div class="cal-section">
                                <h4 class="cal-section-title">Details</h4>

                                @if ($viewingEvent->location)
                                    <div class="cal-detail-row">
                                        <span class="cal-detail-row-icon">
                                            @include('calender::livewire.partials.icon', ['name' => 'map-pin'])
                                        </span>
                                        <div>
                                            <p class="cal-detail-label">Location</p>
                                            <p class="cal-detail-value">{{ $viewingEvent->location }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($viewingEvent->description)
                                    <div class="cal-detail-row">
                                        <span class="cal-detail-row-icon">
                                            @include('calender::livewire.partials.icon', ['name' => 'edit'])
                                        </span>
                                        <div>
                                            <p class="cal-detail-label">Description</p>
                                            <p class="cal-detail-value cal-detail-value--multiline">{{ $viewingEvent->description }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($viewingEvent->reminder_minutes)
                                    <div class="cal-detail-row">
                                        <span class="cal-detail-row-icon">
                                            @include('calender::livewire.partials.icon', ['name' => 'bell'])
                                        </span>
                                        <div>
                                            <p class="cal-detail-label">Reminder</p>
                                            <p class="cal-detail-value">
                                                {{ $viewingEvent->reminder_minutes }} minutes before
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if ($viewingEvent->organizer)
                                    <div class="cal-detail-row">
                                        <span class="cal-detail-row-icon">
                                            @include('calender::livewire.partials.icon', ['name' => 'user'])
                                        </span>
                                        <div>
                                            <p class="cal-detail-label">Organizer</p>
                                            <p class="cal-detail-value">{{ $viewingEvent->organizer }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($viewingEvent->guest_list)
                                    <div class="cal-detail-row">
                                        <span class="cal-detail-row-icon">
                                            @include('calender::livewire.partials.icon', ['name' => 'users'])
                                        </span>
                                        <div>
                                            <p class="cal-detail-label">Guests</p>
                                            <p class="cal-detail-value">
                                                {{ is_array($viewingEvent->guest_list) ? implode(', ', $viewingEvent->guest_list) : $viewingEvent->guest_list }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="cal-section">
                            <div class="cal-detail-meta">
                                <span>Created</span>
                                <strong>{{ $viewingEvent->created_at?->format('M d, Y') }}</strong>
                            </div>
                            @if ($viewingEvent->updated_at?->format('Y-m-d') !== $viewingEvent->created_at?->format('Y-m-d'))
                                <div class="cal-detail-meta">
                                    <span>Updated</span>
                                    <strong>{{ $viewingEvent->updated_at?->format('M d, Y') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="cal-modal-foot cal-modal-foot--split">
                        <button type="button" class="cal-btn cal-btn--danger"
                            wire:click="confirmDelete({{ $viewingEvent->id }})">
                            @include('calender::livewire.partials.icon', ['name' => 'trash'])
                            Delete
                        </button>
                        <span class="cal-foot-spacer"></span>
                        <button type="button" class="cal-btn" wire:click="closeViewModal">
                            Close
                        </button>
                        <button type="button" class="cal-btn cal-btn--primary"
                            wire:click="editEvent({{ $viewingEvent->id }})">
                            @include('calender::livewire.partials.icon', ['name' => 'edit'])
                            Edit
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- ============================= DELETE MODAL ============================= -->
    @if ($showDeleteModal)
        <div class="cal-modal-backdrop"></div>
        <div class="cal-modal-layer" x-data @keydown.escape.window="$wire.cancelDelete()"
            @click.self="$wire.cancelDelete()">
            <div class="cal-modal cal-modal--confirm" role="alertdialog" aria-modal="true"
                aria-labelledby="cal-delete-title" aria-describedby="cal-delete-description">
                <div class="cal-confirm-body">
                    <span class="cal-confirm-icon">
                        @include('calender::livewire.partials.icon', ['name' => 'trash'])
                    </span>
                    <div>
                        <h3 id="cal-delete-title" class="cal-modal-title">Delete event?</h3>
                        <p id="cal-delete-description" class="cal-confirm-text">
                            <strong>{{ $deletingEventTitle }}</strong> will be permanently deleted. This action
                            cannot be undone.
                        </p>
                    </div>
                </div>

                <div class="cal-modal-foot">
                    <button type="button" class="cal-btn" wire:click="cancelDelete"
                        wire:loading.attr="disabled" wire:target="deleteEvent">
                        Cancel
                    </button>
                    <button type="button" class="cal-btn cal-btn--danger-solid" wire:click="deleteEvent"
                        wire:loading.attr="disabled" wire:target="deleteEvent">
                        <span wire:loading.remove wire:target="deleteEvent">Delete event</span>
                        <span wire:loading wire:target="deleteEvent">Deleting...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

@assets
    <link rel="stylesheet"
        href="{{ route('calender.assets.css') }}?v={{ \Developerawam\Calender\Http\Controllers\CalenderAssetController::version() }}">
@endassets
