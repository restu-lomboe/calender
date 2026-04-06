<div class="calendar-container">
    <div class="row">
        <!-- Main Calendar -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <!-- Calendar Header -->
                <div class="card-header bg-white border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">
                                {{ $monthYear }}
                            </h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <button wire:click="previousMonth" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-chevron-left"></i> Prev
                            </button>
                            <button wire:click="today" class="btn btn-sm btn-outline-primary mx-2">
                                Today
                            </button>
                            <button wire:click="nextMonth" class="btn btn-sm btn-outline-secondary">
                                Next <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Calendar Grid -->
                <div class="card-body p-4">
                    <!-- Day names header -->
                    <div class="calendar-weekdays mb-3">
                        @foreach ($dayNames as $dayName)
                            <div class="calendar-weekday text-center fw-bold text-muted small">
                                {{ $dayName }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Calendar days grid -->
                    @foreach ($calendarGrid as $week)
                        <div class="calendar-week">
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
                                    style="cursor: pointer; position: relative;">

                                    <div class="day-number">
                                        {{ $day['date']->day }}
                                    </div>

                                    <!-- Events for this day -->
                                    <div class="day-events">
                                        @forelse($dayEventsForDate as $event)
                                            <div class="event-badge"
                                                style="background-color: {{ \Developerawam\Calender\Models\Event::find($event['id'])->getDisplayColor() ?? '#0d6efd' }}; color: white; padding: 2px 4px; border-radius: 2px; font-size: 0.65rem; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $event['title'] }}
                                            </div>
                                        @empty
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar with event details -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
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

                <div class="card-body">
                    @forelse($dayEvents as $event)
                        <div class="event-item p-3 mb-3 border rounded"
                            style="border-left: 4px solid {{ \Developerawam\Calender\Models\Event::find($event['id'])->getDisplayColor() ?? '#0d6efd' }};">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <h6 class="mb-1">{{ $event['title'] }}</h6>
                                    <small class="text-muted d-block">
                                        @if ($event['is_all_day'])
                                            All day
                                        @else
                                            {{ $event['start_time'] ?? '—' }} - {{ $event['end_time'] ?? '—' }}
                                        @endif
                                    </small>
                                    @if ($event['location'])
                                        <small class="text-muted d-block">
                                            <i class="bi bi-geo-alt"></i> {{ $event['location'] }}
                                        </small>
                                    @endif
                                </div>
                                <button wire:click="deleteEvent({{ $event['id'] }})"
                                    class="btn btn-sm btn-outline-danger" wire:confirm="Delete this event?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">
                            No events scheduled
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Event Modal -->
    @if ($showEventModal)
        <div class="modal-backdrop"
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;">
        </div>
        <div class="modal d-block" style="z-index: 1000;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 bg-light">
                        <h5 class="modal-title">Create Event</h5>
                        <button wire:click="closeEventModal" type="button" class="btn-close"></button>
                    </div>

                    <div class="modal-body">
                        <form wire:submit.prevent="saveEvent">
                            <div class="mb-3">
                                <label class="form-label">Event Title</label>
                                <input wire:model="eventForm.title" type="text" class="form-control"
                                    placeholder="Event title" required>
                                @error('eventForm.title')
                                    <small class="d-block text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input wire:model="eventForm.start_date" type="date" class="form-control" required>
                                @error('eventForm.start_date')
                                    <small class="d-block text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input wire:model="eventForm.end_date" type="date" class="form-control" required>
                                @error('eventForm.end_date')
                                    <small class="d-block text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Time</label>
                                    <input wire:model="eventForm.start_time" type="time" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Time</label>
                                    <input wire:model="eventForm.end_time" type="time" class="form-control">
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input wire:model.live="eventForm.is_all_day" type="checkbox" class="form-check-input"
                                    id="allDayCheck">
                                <label class="form-check-label" for="allDayCheck">
                                    All Day Event
                                </label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Location</label>
                                <input wire:model="eventForm.location" type="text" class="form-control"
                                    placeholder="Event location">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea wire:model="eventForm.description" class="form-control" rows="3" placeholder="Event description"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Color</label>
                                <select wire:model="eventForm.color" class="form-select">
                                    @foreach ($colorOptions as $color)
                                        <option value="{{ $color }}">{{ ucfirst($color) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <button wire:click="closeEventModal" type="button" class="btn btn-secondary">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    Create Event
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .calendar-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    .calendar-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }

    .calendar-weekday {
        padding: 0.75rem 0;
        border-bottom: 2px solid #e9ecef;
    }

    .calendar-week {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .calendar-day {
        aspect-ratio: 1 / 1;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        padding: 0.5rem;
        background-color: #fff;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        min-height: 80px;
    }

    .calendar-day:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .calendar-day.current-month {
        color: #212529;
    }

    .calendar-day.other-month {
        color: #adb5bd;
        background-color: #f8f9fa;
    }

    .calendar-day.today {
        background-color: #e7f3ff;
        border-color: #0d6efd;
        font-weight: bold;
    }

    .calendar-day.selected {
        background-color: #e7f3ff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
    }

    .calendar-day.today .day-number {
        color: #0d6efd;
    }

    .day-number {
        font-weight: 500;
        font-size: 0.9rem;
    }

    .day-events {
        flex: 1;
        font-size: 0.7rem;
        overflow: hidden;
    }

    .event-badge {
        display: block;
        margin-top: 2px;
    }

    .event-item {
        background-color: #f8f9fa;
        transition: all 0.2s ease;
    }

    .event-item:hover {
        background-color: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Modal styles */
    .modal {
        display: none !important;
    }

    .modal.d-block {
        display: block !important;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .calendar-day {
            min-height: 60px;
        }

        .day-number {
            font-size: 0.8rem;
        }
    }
</style>
