<div class="calender-app">
    <div class="cal-card">
        <header class="cal-head">
            <div class="cal-toolbar">
                <div class="cal-toolbar-title">
                    <h2 class="cal-title">{{ $monthYear }}</h2>
                    <p class="cal-subtitle">Select a date to see it here</p>
                </div>

                <div class="cal-toolbar-controls">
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
                                $isWeekend = $loop->first || $loop->last;
                            @endphp

                            <button type="button"
                                class="cal-day cal-day--compact {{ $day['isCurrentMonth'] ? '' : 'is-outside' }} {{ $day['isToday'] ? 'is-today' : '' }} {{ $selectedDate === $dateString ? 'is-selected' : '' }} {{ $isWeekend ? 'is-weekend' : '' }}"
                                wire:key="simple-day-{{ $dateString }}"
                                wire:click="selectDate('{{ $dateString }}')"
                                aria-label="{{ $day['date']->format('l, F j, Y') }}"
                                aria-pressed="{{ $selectedDate === $dateString ? 'true' : 'false' }}">
                                <span class="cal-day-num">{{ $day['date']->day }}</span>
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        @if ($selectedDate)
            <div class="cal-footer">
                <span>
                    Selected date
                    <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}</strong>
                </span>
                <div class="cal-footer-actions">
                    <button type="button" class="cal-btn cal-btn--ghost cal-btn--sm" wire:click="clearSelection">
                        Clear
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

@assets
    <link rel="stylesheet"
        href="{{ route('calender.assets.css') }}?v={{ \Developerawam\Calender\Http\Controllers\CalenderAssetController::version() }}">
@endassets
