<div class="calendar-container">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Calendar Header -->
        <div class="border-b border-gray-200 bg-white rounded-t-lg">
            <div class="px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">
                            {{ $monthYear }}
                        </h4>
                    </div>
                    <div class="flex gap-2">
                        <button wire:click="previousMonth"
                            class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            ← Prev
                        </button>
                        <button wire:click="today"
                            class="px-3 py-2 text-sm font-medium text-blue-700 bg-blue-50 border border-blue-300 rounded-md hover:bg-blue-100 transition-colors">
                            Today
                        </button>
                        <button wire:click="nextMonth"
                            class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            Next →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="p-6">
            <!-- Day names header -->
            <div class="grid grid-cols-7 gap-2 mb-4">
                @foreach ($dayNames as $dayName)
                    <div class="text-center font-semibold text-gray-600 text-sm py-3 border-b border-gray-200">
                        {{ $dayName }}
                    </div>
                @endforeach
            </div>

            <!-- Calendar days grid -->
            @foreach ($calendarGrid as $week)
                <div class="grid grid-cols-7 gap-2 mb-2">
                    @foreach ($week as $day)
                        <div class="
                            @if ($day['isCurrentMonth']) bg-white text-gray-900
                            @else
                                bg-gray-50 text-gray-400 @endif
                            @if ($day['isToday']) ring-2 ring-blue-500 ring-offset-1 bg-blue-50 @endif
                            aspect-square border border-gray-200 rounded-lg p-2
                            hover:bg-gray-100 hover:shadow-md transition-all cursor-pointer min-h-24"
                            wire:click="selectDate('{{ $day['date']->format('Y-m-d') }}')">
                            <div class="font-semibold text-sm mb-1">
                                {{ $day['date']->day }}
                            </div>

                            <!-- Events placeholder -->
                            <div class="text-xs space-y-0.5">
                                {{-- Events will be displayed here --}}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Calendar Footer Info -->
        @if ($selectedDate)
            <div class="bg-gray-50 border-t border-gray-200 px-6 py-3 rounded-b-lg">
                <small class="text-gray-600">
                    Selected: <strong class="text-gray-900">{{ $selectedDate }}</strong>
                </small>
            </div>
        @endif
    </div>
</div>

<style>
    .calendar-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .calendar-container .aspect-square {
            min-height: 60px;
        }

        .calendar-container .text-sm {
            font-size: 0.75rem;
        }
    }
</style>
