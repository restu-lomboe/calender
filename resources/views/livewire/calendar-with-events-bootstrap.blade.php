<div data-bs-theme="auto">
    <div style="background: var(--bs-body-bg); transition: background-color 0.3s ease;">
        <div class="container-lg">
            <div class="row g-4">
                <!-- Main Calendar -->
                <div class="col-lg-8 px-0 mt-0">
                    <div class="card shadow-sm border-0">
                        <!-- Header -->
                        <div class="card-header bg-white p-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="mb-0 fw-bold">{{ $monthYear }}</h3>
                                <div class="btn-group" role="group">
                                    <button wire:click="previousMonth" class="btn btn-outline-primary"
                                        title="Previous month">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <button wire:click="today" class="btn btn-primary" title="Go to today">
                                        Today
                                    </button>
                                    <button wire:click="nextMonth" class="btn btn-outline-primary" title="Next month">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-uppercase mb-2">Month</label>
                                    <select wire:model.live="month" wire:change="updateMonth($event.target.value)"
                                        class="form-select form-select-sm">
                                        @foreach ($months as $monthNum => $monthName)
                                            <option value="{{ $monthNum }}"
                                                {{ $month == $monthNum ? 'selected' : '' }}>
                                                {{ $monthName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-uppercase mb-2">Year</label>
                                    <select wire:model.live="year" wire:change="updateYear($event.target.value)"
                                        class="form-select form-select-sm">
                                        @foreach ($availableYears as $yearOption)
                                            <option value="{{ $yearOption }}"
                                                {{ $year == $yearOption ? 'selected' : '' }}>
                                                {{ $yearOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Calendar Grid -->
                        <div class="card-body p-4">
                            <!-- Weekday Headers -->
                            <div
                                style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 0.5rem; margin-bottom: 1rem;">
                                @foreach ($dayNames as $dayName)
                                    <div class="text-center fw-bold text-muted py-2 border-bottom"
                                        style="font-size: 0.85rem;">
                                        {{ $dayName }}
                                    </div>
                                @endforeach
                            </div>

                            <!-- Calendar Days -->
                            @foreach ($calendarGrid as $week)
                                <div
                                    style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 0.5rem; margin-bottom: 0.5rem;">
                                    @foreach ($week as $day)
                                        <?php
                                        $dateString = $day['date']->format('Y-m-d');
                                        $dayEventsForDate = collect($events)
                                            ->filter(function ($event) use ($dateString) {
                                                $startDate = \Carbon\Carbon::parse($event['start_date'])->toDateString();
                                                $endDate = \Carbon\Carbon::parse($event['end_date'])->toDateString();
                                                return $startDate <= $dateString && $endDate >= $dateString;
                                            })
                                            ->values();
                                        ?>
                                        <div class="calendar-day @if ($day['isCurrentMonth']) current-month @else other-month @endif @if ($day['isToday']) today @endif @if ($selectedDate === $dateString) selected @endif"
                                            wire:click="selectDate('{{ $dateString }}')"
                                            style="cursor: pointer; min-height: 100px; padding: 0.75rem; border: 1px solid #e9ecef; border-radius: 0.375rem; background-color: #fff; transition: all 0.2s ease; display: flex; flex-direction: column;"
                                            @dragover.prevent="$el.classList.add('drag-over')"
                                            @dragleave="$el.classList.remove('drag-over')"
                                            @drop.prevent="async () => {
                                        $el.classList.remove('drag-over');
                                        const eventId = event.dataTransfer.getData('eventId');
                                        if (eventId) {
                                            await $wire.call('dropEventOnDate', parseInt(eventId), '{{ $dateString }}');
                                        }
                                    }">

                                            <div class="fw-bold small mb-2">{{ $day['date']->day }}</div>
                                            <div class="small flex-grow-1"
                                                style="width: 100%; min-width: 0; overflow: hidden;">
                                                @forelse($dayEventsForDate->take(2) as $event)
                                                    <div style="background-color: {{ $event['display_color'] ?? '#0d6efd' }}; color: white; cursor: move; font-size: 0.7rem; display: block; width: 100%; height: 1.2rem; line-height: 1rem; box-sizing: border-box; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; padding: 0.1rem 0.4rem; margin-bottom: 0.25rem; border-radius: 0.25rem; font-weight: 500;"
                                                        draggable="true" title="{{ $event['title'] }}"
                                                        @dragstart="($event.dataTransfer.effectAllowed = 'move', $event.dataTransfer.setData('eventId', '{{ $event['id'] }}'))"
                                                        @click.stop="$wire.call('viewEvent', {{ $event['id'] }})">
                                                        {{ $event['title'] }}
                                                    </div>
                                                @empty
                                                @endforelse

                                                @if ($dayEventsForDate->count() > 2)
                                                    <div class="badge bg-secondary rounded-1 d-block"
                                                        style="font-size: 0.7rem;">
                                                        +{{ $dayEventsForDate->count() - 2 }} more
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sidebar with Event Details -->
                <div class="col-lg-4 card shadow-sm border-0 mt-0">
                    <!-- Header -->
                    <div
                        class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">
                            @if ($selectedDate)
                                {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}
                            @else
                                Select a date
                            @endif
                        </h6>
                        @if ($selectedDate)
                            <button wire:click="openNewEvent" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus"></i> Event
                            </button>
                        @endif
                    </div>

                    <!-- Search -->
                    <div class="p-3 border-bottom">
                        <div class="input-group input-group-sm">
                            <input wire:model.live="searchQuery" wire:input="searchEvents" type="text"
                                placeholder="Search events..." class="form-control" aria-label="Search events">
                            @if (!empty($searchQuery))
                                <button wire:click="clearSearch" class="btn btn-outline-secondary" type="button"
                                    title="Clear search">
                                    <i class="bi bi-x"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Event List -->
                    <div class="list-group list-group-flush" style="max-height: 500px; overflow-y: auto;">
                        @if (!empty($searchQuery))
                            <!-- Search Results -->
                            @forelse ($searchResults as $event)
                                <a href="#" class="list-group-item list-group-item-action p-3"
                                    wire:click.prevent="viewEvent({{ $event['id'] }})"
                                    style="border-left: 4px solid {{ $event['display_color'] ?? '#0d6efd' }};">
                                    <div class="d-flex w-100 justify-content-between align-items-start gap-2">
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="mb-1 text-truncate">{{ $event['title'] }}</h6>
                                            <small class="text-muted d-block">
                                                {{ \Carbon\Carbon::parse($event['start_date'])->format('M d') }} -
                                                {{ \Carbon\Carbon::parse($event['end_date'])->format('M d, Y') }}
                                            </small>
                                            @if ($event['location'])
                                                <small class="text-muted d-block"><i class="bi bi-geo-alt"></i>
                                                    {{ $event['location'] }}</small>
                                            @endif
                                        </div>
                                        <button wire:click.stop="deleteEvent({{ $event['id'] }})"
                                            wire:confirm="Delete this event?"
                                            class="btn btn-sm btn-outline-danger flex-shrink-0" title="Delete event">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted">
                                    <i class="bi bi-search fs-4"></i>
                                    <p class="small mt-2">No events found</p>
                                </div>
                            @endforelse
                        @else
                            <!-- Day Events -->
                            @forelse($dayEvents as $event)
                                <a href="#" class="list-group-item list-group-item-action p-3"
                                    wire:click.prevent="viewEvent({{ $event['id'] }})"
                                    style="border-left: 4px solid {{ $event['display_color'] ?? '#0d6efd' }};">
                                    <div class="d-flex w-100 justify-content-between align-items-start gap-2">
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="mb-1 text-truncate">{{ $event['title'] }}</h6>
                                            <small class="text-muted d-block">
                                                @if ($event['is_all_day'])
                                                    <i class="bi bi-clock"></i> All day
                                                @else
                                                    <i class="bi bi-clock"></i> {{ $event['start_time'] ?? '—' }} -
                                                    {{ $event['end_time'] ?? '—' }}
                                                @endif
                                            </small>
                                            @if ($event['location'])
                                                <small class="text-muted d-block"><i class="bi bi-geo-alt"></i>
                                                    {{ $event['location'] }}</small>
                                            @endif
                                        </div>
                                        <button wire:click.stop="deleteEvent({{ $event['id'] }})"
                                            wire:confirm="Delete this event?"
                                            class="btn btn-sm btn-outline-danger flex-shrink-0" title="Delete event">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted">
                                    <i class="bi bi-calendar-check fs-4"></i>
                                    <p class="small mt-2">No events scheduled</p>
                                </div>
                            @endforelse
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Modal -->
    @if ($showEventModal)
        <div class="modal-backdrop fade show" style="display: block;"></div>
        <div class="modal fade show d-block" tabindex="-1"
            style="display: flex; align-items: center; justify-content: center; position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 1050;">
            <div class="modal-dialog modal-xl modal-dialog-scrollable"
                style="width: 90%; max-width: 600px; margin: 0;">
                <div class="modal-content border-0 shadow-lg">
                    <form wire:submit.prevent="saveEvent">
                        <div class="modal-header bg-gradient border-0 py-3">
                            <div>
                                <h5 class="modal-title fw-bold">
                                    {{ $isEditingEvent ? '✎ Update Event' : '➕ Create Event' }}</h5>
                                <small
                                    class="text-muted">{{ $isEditingEvent ? 'Modify your event details' : 'Add a new event to your calendar' }}</small>
                            </div>
                            <button wire:click="closeEventModal" type="button" class="btn-close"></button>
                        </div>

                        <div class="modal-body">
                            @if (session()->has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session()->has('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($useCustomForm && $customFormView)
                                <!-- Custom Form View -->
                                @include($customFormView)
                            @else
                                <!-- Default Form with Configurable Fields -->
                                <div class="row">
                                    @if ($formFields['title'] ?? true)
                                        <div class="col-12 mb-3">
                                            <label class="form-label fw-semibold">📌 Event Title</label>
                                            <input wire:model="eventForm.title" type="text"
                                                class="form-control form-control-lg" placeholder="Enter event title"
                                                required>
                                            @error('eventForm.title')
                                                <small class="d-block text-danger mt-1"><i
                                                        class="bi bi-exclamation-triangle"></i>
                                                    {{ $message }}</small>
                                            @enderror
                                        </div>
                                    @endif

                                    @if ($formFields['start_date'] ?? true)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">📅 Start Date</label>
                                            <input wire:model="eventForm.start_date" type="date"
                                                class="form-control" required>
                                            @error('eventForm.start_date')
                                                <small class="d-block text-danger mt-1">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    @endif

                                    @if ($formFields['end_date'] ?? true)
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">📅 End Date</label>
                                            <input wire:model="eventForm.end_date" type="date"
                                                class="form-control" required>
                                            @error('eventForm.end_date')
                                                <small class="d-block text-danger mt-1">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    @endif
                                </div>

                                @if (($formFields['start_time'] ?? true) || ($formFields['end_time'] ?? true))
                                    <div class="row">
                                        @if ($formFields['start_time'] ?? true)
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">⏰ Start Time</label>
                                                <input wire:model="eventForm.start_time" type="time"
                                                    class="form-control">
                                            </div>
                                        @endif
                                        @if ($formFields['end_time'] ?? true)
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">⏰ End Time</label>
                                                <input wire:model="eventForm.end_time" type="time"
                                                    class="form-control">
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if ($formFields['is_all_day'] ?? true)
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input wire:model.live="eventForm.is_all_day" type="checkbox"
                                                class="form-check-input" id="allDayCheck">
                                            <label class="form-check-label" for="allDayCheck">
                                                <strong>All Day Event</strong>
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                @if ($formFields['location'] ?? true)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">📍 Location</label>
                                        <input wire:model="eventForm.location" type="text" class="form-control"
                                            placeholder="Event location">
                                    </div>
                                @endif

                                @if ($formFields['description'] ?? true)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">📝 Description</label>
                                        <textarea wire:model="eventForm.description" class="form-control" rows="3" placeholder="Add event details..."></textarea>
                                    </div>
                                @endif

                                @if ($formFields['color'] ?? true)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">🎨 Color</label>
                                        <select wire:model="eventForm.color" class="form-select">
                                            @foreach ($colorOptions as $color)
                                                <option value="{{ $color }}">{{ ucfirst($color) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                @if ($formFields['reminder_minutes'] ?? false)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">🔔 Reminder</label>
                                        <input wire:model="eventForm.reminder_minutes" type="number"
                                            class="form-control" placeholder="Minutes before event" min="0">
                                    </div>
                                @endif

                                @if ($formFields['organizer'] ?? false)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">👤 Organizer</label>
                                        <input wire:model="eventForm.organizer" type="text" class="form-control"
                                            placeholder="Organizer name">
                                    </div>
                                @endif

                                @if ($formFields['guest_list'] ?? false)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">👥 Guest List</label>
                                        <textarea wire:model="eventForm.guest_list" class="form-control" rows="2"
                                            placeholder="Guest emails (one per line)"></textarea>
                                    </div>
                                @endif
                            @endif

                        </div>
                        <div class="modal-footer bg-light border-top">
                            <button wire:click="closeEventModal" type="button" class="btn btn-light">
                                ✕ Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check"></i> {{ $isEditingEvent ? 'Update Event' : 'Create Event' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- View Event Modal -->
    @if ($showViewModal && $viewingEventId)
        @php
            $event = \Developerawam\Calender\Models\Event::find($viewingEventId);
        @endphp
        <div class="modal fade show d-block" tabindex="-1"
            style="display: flex; align-items: center; justify-content: center; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1050;">
            <div class="modal-dialog" style="width: 90%; max-width: 500px; margin: 0;">
                <div class="modal-content border-0 shadow-lg">
                    @if ($event)
                        <div class="modal-header bg-white border-0 py-3"
                            style="border-bottom: 3px solid {{ $event->getDisplayColor() }}; padding-left: 1.5rem;">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 12px; height: 12px; border-radius: 50%; background-color: {{ $event->getDisplayColor() }};">
                                </div>
                                <h5 class="modal-title fw-bold mb-0">{{ $event->title }}</h5>
                            </div>
                            <button wire:click="closeViewModal" type="button" class="btn-close"></button>
                        </div>

                        <div class="modal-body">
                            <!-- Date & Time Info -->
                            <div class="card border-0 bg-light mb-3">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <p class="mb-1"><small class="text-muted fw-bold">📅 START DATE</small>
                                            </p>
                                            <p class="mb-0 fw-semibold">
                                                {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="mb-1"><small class="text-muted fw-bold">📅 END DATE</small>
                                            </p>
                                            <p class="mb-0 fw-semibold">
                                                {{ \Carbon\Carbon::parse($event->end_date)->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    @if (!$event->is_all_day)
                                        <hr class="my-2">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <p class="mb-1"><small class="text-muted fw-bold">⏰ START
                                                        TIME</small></p>
                                                <p class="mb-0 fw-semibold">{{ $event->start_time ?? '—' }}</p>
                                            </div>
                                            <div class="col-6">
                                                <p class="mb-1"><small class="text-muted fw-bold">⏰ END TIME</small>
                                                </p>
                                                <p class="mb-0 fw-semibold">{{ $event->end_time ?? '—' }}</p>
                                            </div>
                                        </div>
                                    @else
                                        <div class="mt-2">
                                            <span class="badge"
                                                style="background-color: {{ $event->getDisplayColor() }}20; color: {{ $event->getDisplayColor() }};">📌
                                                All Day Event</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Details Section -->
                            @if ($event->description || $event->location)
                                <div class="card border-0 bg-light mb-3">
                                    <div class="card-body">
                                        @if ($event->description)
                                            <p class="mb-2"><small class="text-muted fw-bold">📝 DESCRIPTION</small>
                                            </p>
                                            <p class="mb-3">{{ $event->description }}</p>
                                        @endif
                                        @if ($event->location)
                                            <p class="mb-2"><small class="text-muted fw-bold">📍 LOCATION</small>
                                            </p>
                                            <p class="mb-0"><i class="bi bi-geo-alt"></i> {{ $event->location }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Color Badge -->
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <small class="text-muted fw-bold">🎨 COLOR:</small>
                                <div class="d-flex align-items-center gap-2">
                                    <div
                                        style="width: 20px; height: 20px; border-radius: 50%; background-color: {{ $event->getDisplayColor() }}; border: 2px solid #ddd;">
                                    </div>
                                    <span class="fw-semibold">{{ ucfirst($event->color) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light border-top">
                            <button wire:click="closeViewModal" type="button" class="btn btn-light">
                                ✕ Close
                            </button>
                            <button wire:click="editEvent({{ $event->id }})" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button wire:click="deleteEvent({{ $event->id }})" wire:confirm="Delete this event?"
                                class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .calendar-day {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .calendar-day:hover {
        background-color: #f8f9fa;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .calendar-day.current-month {
        color: #212529;
        background-color: #fff;
    }

    .calendar-day.other-month {
        color: #adb5bd;
        background-color: #f8f9fa;
    }

    .calendar-day.today {
        background-color: #cfe2ff;
        border: 2px solid #0d6efd !important;
        font-weight: 600;
    }

    .calendar-day.selected {
        background-color: #cfe2ff;
        border: 2px solid #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
    }

    .calendar-day.drag-over {
        background-color: #e7f3ff;
        border-color: #0d6efd;
    }

    .calendar-day.today .fw-bold {
        color: #0d6efd;
    }

    .modal-backdrop.fade {
        opacity: 0.5;
    }

    .modal.d-block {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    .list-group-item {
        border-left-width: 4px;
        border-left-style: solid;
    }

    .list-group-item-action {
        cursor: pointer;
    }

    .list-group-item-action:hover {
        background-color: #f8f9fa;
    }

    /* Dark Mode Support */
    @media (prefers-color-scheme: dark) {
        [data-bs-theme="auto"] {
            color-scheme: dark;
        }

        [data-bs-theme="auto"] .calendar-day {
            background-color: #212529 !important;
            color: #e9ecef !important;
            border-color: #495057 !important;
        }

        [data-bs-theme="auto"] .calendar-day:hover {
            background-color: #2d3137 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
        }

        [data-bs-theme="auto"] .calendar-day.current-month {
            color: #e9ecef !important;
            background-color: #212529 !important;
        }

        [data-bs-theme="auto"] .calendar-day.other-month {
            color: #6c757d !important;
            background-color: #1a1d20 !important;
        }

        [data-bs-theme="auto"] .calendar-day.today {
            background-color: #1a3a52 !important;
            border-color: #0d6efd !important;
        }

        [data-bs-theme="auto"] .calendar-day.selected {
            background-color: #1a3a52 !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.25) !important;
        }

        [data-bs-theme="auto"] .calendar-day.drag-over {
            background-color: #1a3a52 !important;
            border-color: #0d6efd !important;
        }

        [data-bs-theme="auto"] .card {
            background-color: #212529 !important;
            border-color: #495057 !important;
            color: #e9ecef;
        }

        [data-bs-theme="auto"] .card-header {
            background-color: #1a1d20 !important;
            border-bottom-color: #495057 !important;
        }

        [data-bs-theme="auto"] .card-body {
            background-color: #212529;
        }

        [data-bs-theme="auto"] .form-control,
        [data-bs-theme="auto"] .form-select {
            background-color: #1a1d20;
            border-color: #495057;
            color: #e9ecef;
        }

        [data-bs-theme="auto"] .form-control:focus,
        [data-bs-theme="auto"] .form-select:focus {
            background-color: #1a1d20;
            border-color: #0d6efd;
            color: #e9ecef;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        [data-bs-theme="auto"] .modal-content {
            background-color: #212529;
            color: #e9ecef;
        }

        [data-bs-theme="auto"] .modal-header {
            background-color: #1a1d20;
            border-bottom-color: #495057;
        }

        [data-bs-theme="auto"] .modal-footer {
            background-color: #1a1d20;
            border-top-color: #495057;
        }

        [data-bs-theme="auto"] .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.7);
        }

        [data-bs-theme="auto"] .list-group-item {
            background-color: #212529;
            color: #e9ecef;
            border-color: #495057;
        }

        [data-bs-theme="auto"] .list-group-item-action:hover {
            background-color: #2d3137;
        }

        [data-bs-theme="auto"] .bg-light {
            background-color: #1a1d20 !important;
        }

        [data-bs-theme="auto"] .bg-white {
            background-color: #212529 !important;
        }

        [data-bs-theme="auto"] .text-muted {
            color: #adb5bd !important;
        }

        [data-bs-theme="auto"] .border-bottom,
        [data-bs-theme="auto"] .border {
            border-color: #495057 !important;
        }

        [data-bs-theme="auto"] .btn-light {
            background-color: #495057;
            color: #e9ecef;
        }

        [data-bs-theme="auto"] .btn-light:hover {
            background-color: #6c757d;
        }

        [data-bs-theme="auto"] .badge {
            background-color: #495057 !important;
        }

        [data-bs-theme="auto"] .input-group-text {
            background-color: #1a1d20;
            border-color: #495057;
            color: #e9ecef;
        }
    }

    @media (max-width: 768px) {
        .calendar-day {
            min-height: 80px;
        }
    }
</style>
