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
@endphp

<div class="calender-app">
    @if (session()->has('success'))
        <div class="cal-alert cal-alert--success cal-toast">{{ session('success') }}</div>
    @endif

    @if (session()->has('error') && !$showEventModal && !$showViewModal)
        <div class="cal-alert cal-alert--error cal-toast">{{ session('error') }}</div>
    @endif

    <div class="cal-layout">
        <!-- ============================ MAIN CALENDAR ============================ -->
        <section class="cal-main">
            <div class="cal-card">
                <header class="cal-head">
                    <div class="cal-head-row">
                        <div>
                            <h2 class="cal-title">{{ $monthYear }}</h2>
                            <p class="cal-subtitle">Month view</p>
                        </div>

                        <div class="cal-nav">
                            <button type="button" class="cal-btn cal-btn--icon" wire:click="previousMonth"
                                title="Previous month" aria-label="Previous month">
                                @include('calender::livewire.partials.icon', ['name' => 'chevron-left'])
                            </button>
                            <button type="button" class="cal-btn" wire:click="today">Today</button>
                            <button type="button" class="cal-btn cal-btn--icon" wire:click="nextMonth"
                                title="Next month" aria-label="Next month">
                                @include('calender::livewire.partials.icon', ['name' => 'chevron-right'])
                            </button>
                        </div>
                    </div>

                    <div class="cal-filters">
                        <label class="cal-field">
                            <span class="cal-label">Month</span>
                            <select class="cal-select" wire:change="updateMonth($event.target.value)">
                                @foreach ($months as $monthNum => $monthName)
                                    <option value="{{ $monthNum }}" {{ $month == $monthNum ? 'selected' : '' }}>
                                        {{ $monthName }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="cal-field">
                            <span class="cal-label">Year</span>
                            <select class="cal-select" wire:change="updateYear($event.target.value)">
                                @foreach ($availableYears as $yearOption)
                                    <option value="{{ $yearOption }}" {{ $year == $yearOption ? 'selected' : '' }}>
                                        {{ $yearOption }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </header>

                <div class="cal-body">
                    <div class="cal-weekdays">
                        @foreach ($dayNames as $dayName)
                            <div class="cal-weekday">{{ $dayName }}</div>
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
                                    @endphp

                                    <div class="cal-day {{ $day['isCurrentMonth'] ? '' : 'is-outside' }} {{ $day['isToday'] ? 'is-today' : '' }} {{ $selectedDate === $dateString ? 'is-selected' : '' }}"
                                        wire:click="selectDate('{{ $dateString }}')"
                                        @dragover.prevent="$el.classList.add('is-drag-over')"
                                        @dragleave="$el.classList.remove('is-drag-over')"
                                        @drop.prevent="
                                            $el.classList.remove('is-drag-over');
                                            const eventId = $event.dataTransfer.getData('eventId');
                                            if (eventId) {
                                                $wire.call('dropEventOnDate', parseInt(eventId), '{{ $dateString }}');
                                            }
                                        ">
                                        <span class="cal-day-num">{{ $day['date']->day }}</span>

                                        <div class="cal-day-events">
                                            @forelse ($dayEventsForDate->take(2) as $event)
                                                <button type="button" class="cal-chip"
                                                    style="--cal-chip-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                                    title="{{ $event['title'] }}" draggable="true"
                                                    wire:click.stop="viewEvent({{ $event['id'] }})"
                                                    @dragstart="
                                                        $event.dataTransfer.effectAllowed = 'move';
                                                        $event.dataTransfer.setData('eventId', '{{ $event['id'] }}');
                                                        $el.style.opacity = '0.5';
                                                    "
                                                    @dragend="$el.style.opacity = '1'">
                                                    {{ $event['title'] }}
                                                </button>
                                            @empty
                                            @endforelse

                                            @if ($dayEventsForDate->count() > 2)
                                                <button type="button" class="cal-chip cal-chip--more"
                                                    wire:click.stop="selectDate('{{ $dateString }}')">
                                                    +{{ $dayEventsForDate->count() - 2 }} more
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
            <div class="cal-card">
                <div class="cal-side-head">
                    <div>
                        <h3 class="cal-side-title">
                            {{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->format('M d, Y') : 'Select a date' }}
                        </h3>
                        <p class="cal-subtitle">
                            {{ $selectedDate ? 'Events on this day' : 'Pick a date to see its events' }}
                        </p>
                    </div>

                    @if ($selectedDate)
                        <button type="button" class="cal-btn cal-btn--primary cal-btn--sm" wire:click="openNewEvent">
                            @include('calender::livewire.partials.icon', ['name' => 'plus'])
                            New event
                        </button>
                    @endif
                </div>

                <div class="cal-search">
                    <span class="cal-search-icon">
                        @include('calender::livewire.partials.icon', ['name' => 'search'])
                    </span>
                    <input type="text" class="cal-input" wire:model.live.debounce.300ms="searchQuery"
                        placeholder="Search events..." aria-label="Search events">
                    @if (!empty($searchQuery))
                        <button type="button" class="cal-search-clear" wire:click="clearSearch"
                            aria-label="Clear search">
                            @include('calender::livewire.partials.icon', ['name' => 'x'])
                        </button>
                    @endif
                </div>

                <div class="cal-list">
                    @if (!empty($searchQuery))
                        <div class="cal-list-head">Search results ({{ count($searchResults) }})</div>

                        @forelse ($searchResults as $event)
                            <div class="cal-item" style="--cal-item-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                role="button" tabindex="0" wire:click="viewEvent({{ $event['id'] }})"
                                @keydown.enter="$wire.call('viewEvent', {{ $event['id'] }})">
                                <div class="cal-item-main">
                                    <div class="cal-item-title-row">
                                        <span class="cal-item-title">{{ $event['title'] }}</span>
                                        <span class="cal-badge"
                                            style="--cal-badge-color: {{ $event['display_color'] ?? '#3b82f6' }}; --cal-badge-soft: {{ $event['display_color'] ?? '#3b82f6' }}1a;">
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

                                <div class="cal-item-actions">
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="viewEvent({{ $event['id'] }})" title="View details">
                                        @include('calender::livewire.partials.icon', ['name' => 'eye'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--danger cal-btn--icon"
                                        wire:click.stop="deleteEvent({{ $event['id'] }})"
                                        wire:confirm="Delete this event?" title="Delete event">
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
                                role="button" tabindex="0" wire:click="viewEvent({{ $event['id'] }})"
                                @keydown.enter="$wire.call('viewEvent', {{ $event['id'] }})">
                                <div class="cal-item-main">
                                    <div class="cal-item-title-row">
                                        <span class="cal-item-title">{{ $event['title'] }}</span>
                                        @if (!empty($event['is_all_day']))
                                            <span class="cal-badge cal-badge--muted">All day</span>
                                        @endif
                                    </div>
                                    <div class="cal-item-meta">
                                        @include('calender::livewire.partials.icon', ['name' => 'clock'])
                                        {{ $event['is_all_day'] ? 'All day' : ($event['start_time'] ?? '—') . ' – ' . ($event['end_time'] ?? '—') }}
                                    </div>
                                    @if (!empty($event['location']))
                                        <div class="cal-item-meta">
                                            @include('calender::livewire.partials.icon', ['name' => 'map-pin'])
                                            {{ $event['location'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="cal-item-actions">
                                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--icon"
                                        wire:click.stop="viewEvent({{ $event['id'] }})" title="View details">
                                        @include('calender::livewire.partials.icon', ['name' => 'eye'])
                                    </button>
                                    <button type="button" class="cal-btn cal-btn--danger cal-btn--icon"
                                        wire:click.stop="deleteEvent({{ $event['id'] }})"
                                        wire:confirm="Delete this event?" title="Delete event">
                                        @include('calender::livewire.partials.icon', ['name' => 'trash'])
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="cal-empty">
                                <span class="cal-empty-icon">
                                    @include('calender::livewire.partials.icon', ['name' => 'inbox'])
                                </span>
                                <p>No events scheduled for this day.</p>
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
        <div class="cal-modal-layer" x-data @keydown.escape.window="$wire.closeEventModal()">
            <div class="cal-modal" role="dialog" aria-modal="true"
                aria-label="{{ $isEditingEvent ? 'Update event' : 'Create event' }}">
                <div class="cal-modal-head">
                    <div>
                        <h3 class="cal-modal-title">{{ $isEditingEvent ? 'Update event' : 'Create event' }}</h3>
                        <p class="cal-modal-subtitle">Fill in the details below.</p>
                    </div>
                    <button type="button" class="cal-close" wire:click="closeEventModal" aria-label="Close">
                        @include('calender::livewire.partials.icon', ['name' => 'x'])
                    </button>
                </div>

                <form wire:submit="saveEvent" class="cal-form">
                    <div class="cal-modal-body">
                        @if (session()->has('error'))
                            <div class="cal-alert cal-alert--error" style="margin-bottom: 16px;">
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
                                        <span class="cal-label">Event title <span
                                                style="color: var(--cal-danger);">*</span></span>
                                        <input type="text" class="cal-input" wire:model="eventForm.title"
                                            placeholder="Enter event title" required>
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
                                                    <span class="cal-label">Start date <span
                                                            style="color: var(--cal-danger);">*</span></span>
                                                    <input type="date" class="cal-input"
                                                        wire:model="eventForm.start_date" required>
                                                    @error('eventForm.start_date')
                                                        <span class="cal-error">{{ $message }}</span>
                                                    @enderror
                                                </label>
                                            @endif

                                            @if ($formFields['end_date'] ?? true)
                                                <label class="cal-field">
                                                    <span class="cal-label">End date <span
                                                            style="color: var(--cal-danger);">*</span></span>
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
                                            <div class="cal-color-grid">
                                                @foreach ($colorOptions as $color)
                                                    <button type="button"
                                                        class="cal-swatch {{ ($eventForm['color'] ?? 'blue') === $color ? 'is-active' : '' }}"
                                                        style="--cal-swatch-color: {{ $colorPalette[$color] ?? '#3b82f6' }};"
                                                        wire:click="$set('eventForm.color', '{{ $color }}')">
                                                        {{ ucfirst($color) }}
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
                                                placeholder="Guest emails, one per line"></textarea>
                                        </label>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="cal-modal-foot">
                        <button type="button" class="cal-btn" wire:click="closeEventModal">Cancel</button>
                        <button type="submit" class="cal-btn cal-btn--primary">
                            {{ $isEditingEvent ? 'Update event' : 'Create event' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- =============================== VIEW MODAL ============================= -->
    @if ($showViewModal && $viewingEventId)
        @php
            $viewingEvent = \Developerawam\Calender\Models\Event::find($viewingEventId);
        @endphp

        @if ($viewingEvent)
            <div class="cal-modal-backdrop"></div>
            <div class="cal-modal-layer" x-data @keydown.escape.window="$wire.closeViewModal()">
                <div class="cal-modal cal-modal--sm" role="dialog" aria-modal="true"
                    aria-label="Event details">
                    <div class="cal-detail-accent"
                        style="--cal-detail-color: {{ $viewingEvent->getDisplayColor() }};"></div>

                    <div class="cal-detail-head">
                        <div style="min-width: 0;">
                            <div class="cal-detail-title-row">
                                <h3 class="cal-detail-title">{{ $viewingEvent->title }}</h3>
                                <span class="cal-badge"
                                    style="--cal-badge-color: {{ $viewingEvent->getDisplayColor() }}; --cal-badge-soft: {{ $viewingEvent->getDisplayColor() }}1a;">
                                    {{ ucfirst($viewingEvent->color ?? 'blue') }}
                                </span>
                            </div>
                            @if ($viewingEvent->description)
                                <p class="cal-detail-desc">{{ $viewingEvent->description }}</p>
                            @endif
                        </div>
                        <button type="button" class="cal-close" wire:click="closeViewModal" aria-label="Close">
                            @include('calender::livewire.partials.icon', ['name' => 'x'])
                        </button>
                    </div>

                    <div class="cal-modal-body">
                        <div class="cal-section">
                            <h4 class="cal-section-title">Date &amp; time</h4>

                            <div class="cal-detail-block">
                                @if ($viewingEvent->is_all_day)
                                    <span class="cal-badge cal-badge--muted"
                                        style="margin-bottom: 10px;">All day event</span>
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
                                                {{ $viewingEvent->start_time }}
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
                                                {{ $viewingEvent->end_time }}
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
                                            <p class="cal-detail-value">{{ $viewingEvent->description }}</p>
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
                                                {{ $viewingEvent->reminder_minutes }} minutes before</p>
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

                    <div class="cal-modal-foot">
                        <button type="button" class="cal-btn" wire:click="closeViewModal">Close</button>
                        <button type="button" class="cal-btn" wire:click="editEvent({{ $viewingEvent->id }})">
                            @include('calender::livewire.partials.icon', ['name' => 'edit'])
                            Edit
                        </button>
                        <button type="button" class="cal-btn cal-btn--danger"
                            style="border-color: var(--cal-danger);"
                            wire:click="deleteEvent({{ $viewingEvent->id }})"
                            wire:confirm="Delete this event?">
                            @include('calender::livewire.partials.icon', ['name' => 'trash'])
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

@assets
    <link rel="stylesheet" href="{{ route('calender.assets.css') }}">
@endassets
