<div class="calendar-container">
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
                        <div class="calendar-day @if ($day['isCurrentMonth']) current-month @else other-month @endif @if ($day['isToday']) today @endif"
                            wire:click="selectDate('{{ $day['date']->format('Y-m-d') }}')" style="cursor: pointer;">

                            <div class="day-number">
                                {{ $day['date']->day }}
                            </div>

                            <!-- Events placeholder (you can add events here) -->
                            <div class="day-events">
                                {{-- Events will be displayed here --}}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Calendar Footer Info -->
        @if ($selectedDate)
            <div class="card-footer bg-light">
                <small class="text-muted">
                    Selected: <strong>{{ $selectedDate }}</strong>
                </small>
            </div>
        @endif
    </div>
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

    /* Responsive design */
    @media (max-width: 768px) {
        .calendar-day {
            padding: 0.25rem;
            aspect-ratio: auto;
            min-height: 60px;
        }

        .day-number {
            font-size: 0.8rem;
        }
    }
</style>
