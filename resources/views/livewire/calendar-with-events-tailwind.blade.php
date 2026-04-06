<div class="calendar-container dark:bg-slate-900 transition-colors duration-300">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Calendar -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700">
                <!-- Calendar Header -->
                <div class="border-b border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-t-lg">
                    <div class="px-6 py-4">
                        <div class="flex flex-col gap-4">
                            <!-- Title and Navigation -->
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        {{ $monthYear }}
                                    </h4>
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="previousMonth"
                                        class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                                        ← Prev
                                    </button>
                                    <button wire:click="today"
                                        class="px-3 py-2 text-sm font-medium text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900 border border-blue-300 dark:border-blue-700 rounded-md hover:bg-blue-100 dark:hover:bg-blue-800 transition-colors">
                                        Today
                                    </button>
                                    <button wire:click="nextMonth"
                                        class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                                        Next →
                                    </button>
                                </div>
                            </div>

                            <!-- Month and Year Selectors -->
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <label
                                        class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Month</label>
                                    <select wire:model.live="month" wire:change="updateMonth($event.target.value)"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm bg-white dark:bg-slate-700 text-gray-900 dark:text-white">
                                        @foreach ($months as $monthNum => $monthName)
                                            <option value="{{ $monthNum }}"
                                                {{ $month == $monthNum ? 'selected' : '' }}>
                                                {{ $monthName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <label
                                        class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Year</label>
                                    <select wire:model.live="year" wire:change="updateYear($event.target.value)"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm bg-white dark:bg-slate-700 text-gray-900 dark:text-white">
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
                    </div>
                </div>

                <!-- Calendar Grid -->
                <div class="p-6">
                    <!-- Day names header -->
                    <div class="grid grid-cols-7 gap-2 mb-4">
                        @foreach ($dayNames as $dayName)
                            <div
                                class="text-center font-semibold text-gray-600 dark:text-white text-sm py-3 border-b border-gray-200">
                                {{ $dayName }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Calendar days grid -->
                    @foreach ($calendarGrid as $week)
                        <div class="grid grid-cols-7 gap-2 mb-2">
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
                                <div class="
                                    @if ($day['isCurrentMonth']) bg-white dark:bg-slate-800 text-gray-900 daark:text-white
                                    @else
                                        bg-gray-50 text-gray-400 @endif
                                    @if ($day['isToday']) ring-2 ring-blue-500 ring-offset-1 bg-blue-50 @endif
                                    @if ($selectedDate === $dateString) ring-2 ring-blue-500 ring-offset-1 bg-blue-50 @endif
                                    aspect-square border border-gray-200 rounded-lg p-2
                                    hover:bg-gray-100 hover:shadow-md transition-all cursor-pointer min-h-24
                                    drag-over-bg"
                                    wire:click="selectDate('{{ $dateString }}')"
                                    @dragover.prevent="$el.classList.add('bg-blue-100', 'border-blue-400')"
                                    @dragleave="$el.classList.remove('bg-blue-100', 'border-blue-400')"
                                    @drop.prevent="async () => {
                                        $el.classList.remove('bg-blue-100', 'border-blue-400');
                                        const eventId = event.dataTransfer.getData('eventId');
                                        if (eventId) {
                                            await $wire.call('dropEventOnDate', parseInt(eventId), '{{ $dateString }}');
                                        }
                                    }">
                                    <div
                                        class="font-semibold text-sm mb-1 @if ($day['isCurrentMonth']) dark:text-white @else text-slate-800 @endif">
                                        {{ $day['date']->day }}
                                    </div>

                                    <!-- Events for this day (limit to 2) -->
                                    <div class="text-xs space-y-0.5">
                                        @forelse ($dayEventsForDate->take(2) as $event)
                                            <div class="px-1.5 py-0.5 rounded text-white font-medium text-ellipsis whitespace-nowrap overflow-hidden cursor-move hover:opacity-75 transition-opacity"
                                                style="background-color: {{ $event['display_color'] ?? '#3b82f6' }};"
                                                draggable="true"
                                                @dragstart="($event.dataTransfer.effectAllowed = 'move', $event.dataTransfer.setData('eventId', '{{ $event['id'] }}'))"
                                                @dragend="$el.style.opacity = '1'">
                                                {{ $event['title'] }}
                                            </div>
                                        @empty
                                        @endforelse

                                        @if ($dayEventsForDate->count() > 2)
                                            <div
                                                class="px-1.5 py-0.5 rounded bg-gray-400 text-white font-medium text-ellipsis whitespace-nowrap overflow-hidden">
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

        <!-- Sidebar with event details -->
        <div class="lg:col-span-1">
            <div
                class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 sticky top-6">
                <div class="border-b border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 rounded-t-lg">
                    <div class="px-6 py-4 flex justify-between items-center">
                        <h6 class="font-semibold text-gray-900 dark:text-white">
                            @if ($selectedDate)
                                {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}
                            @else
                                Select a date
                            @endif
                        </h6>
                        @if ($selectedDate)
                            <button wire:click="openNewEvent"
                                class="px-2 py-1.5 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors">
                                + Event
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Search Section -->
                <div class="border-b border-gray-200 dark:border-slate-700 px-6 py-4">
                    <div class="relative">
                        <input wire:model.live="searchQuery" wire:input="searchEvents" type="text"
                            placeholder="Search events..."
                            class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm bg-white dark:bg-slate-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400">
                        @if (!empty($searchQuery))
                            <button wire:click="clearSearch"
                                class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                ✕
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Event List or Search Results -->
                <div class="max-h-96 overflow-y-auto">
                    @if (!empty($searchQuery))
                        <!-- Search Results Header -->
                        <div
                            class="px-6 py-3 bg-blue-50 dark:bg-blue-900 border-b border-blue-200 dark:border-blue-800 sticky top-0 z-10">
                            <p class="text-xs font-semibold text-blue-900 dark:text-blue-300">SEARCH RESULTS
                                ({{ count($searchResults) }}
                                found)</p>
                        </div>
                        @forelse ($searchResults as $event)
                            <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-700 last:border-b-0 hover:bg-blue-50 dark:hover:bg-slate-700 transition-colors cursor-pointer group"
                                style="border-left: 4px solid {{ $event['display_color'] ?? '#3b82f6' }};"
                                wire:click="viewEvent({{ $event['id'] }})">
                                <div class="flex justify-between items-start gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h6 class="font-semibold text-gray-900 dark:text-white text-sm truncate">
                                                {{ $event['title'] }}</h6>
                                            <span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap"
                                                style="background-color: {{ $event['display_color'] ?? '#3b82f6' }}20; color: {{ $event['display_color'] ?? '#3b82f6' }};">
                                                {{ ucfirst($event['color'] ?? 'blue') }}
                                            </span>
                                        </div>
                                        <small class="text-gray-600 dark:text-gray-400 text-xs block">
                                            📅 {{ \Carbon\Carbon::parse($event['start_date'])->format('M d, Y') }}
                                            @if (
                                                \Carbon\Carbon::parse($event['start_date'])->format('Y-m-d') !==
                                                    \Carbon\Carbon::parse($event['end_date'])->format('Y-m-d'))
                                                → {{ \Carbon\Carbon::parse($event['end_date'])->format('M d, Y') }}
                                            @endif
                                        </small>
                                        @if ($event['location'])
                                            <small class="text-gray-600 dark:text-gray-400 text-xs block mt-1">📍
                                                {{ $event['location'] }}</small>
                                        @endif
                                    </div>
                                    <div
                                        class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                                        <button wire:click.stop="viewEvent({{ $event['id'] }})"
                                            class="p-1.5 text-blue-600 hover:text-blue-700 hover:bg-blue-100 rounded transition-colors"
                                            title="View details">
                                            👁️
                                        </button>
                                        <button wire:click.stop="deleteEvent({{ $event['id'] }})"
                                            wire:confirm="Delete this event?"
                                            class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-100 rounded transition-colors"
                                            title="Delete">
                                            🗑️
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <p class="text-gray-500 text-sm">🔍 No events found</p>
                            </div>
                        @endforelse
                    @else
                        <!-- Day Events Header -->
                        @if (count($dayEvents) > 0)
                            <div class="px-6 py-3 bg-blue-50 border-b border-blue-200 sticky top-0 z-10">
                                <p class="text-xs font-semibold text-blue-900">EVENTS ({{ count($dayEvents) }}
                                    scheduled)</p>
                            </div>
                        @endif
                        @forelse ($dayEvents as $event)
                            <div class="px-4 py-3 border-b border-gray-100 last:border-b-0 hover:bg-blue-50 transition-colors cursor-pointer group dark:hover:bg-slate-700"
                                style="border-left: 4px solid {{ $event['display_color'] ?? '#3b82f6' }};"
                                wire:click="viewEvent({{ $event['id'] }})">
                                <div class="flex justify-between items-start gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h6 class="font-semibold text-gray-900 dark:text-white text-sm truncate">
                                                {{ $event['title'] }}</h6>
                                            @if ($event['is_all_day'])
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-300 whitespace-nowrap">All
                                                    Day</span>
                                            @endif
                                        </div>
                                        <small class="text-gray-600 dark:text-gray-400 text-xs block">
                                            ⏰
                                            {{ $event['is_all_day'] ? 'All day' : ($event['start_time'] ?? '—') . ' - ' . ($event['end_time'] ?? '—') }}
                                        </small>
                                        @if ($event['location'])
                                            <small class="text-gray-600 dark:text-gray-400 text-xs block mt-1">📍
                                                {{ $event['location'] }}</small>
                                        @endif
                                    </div>
                                    <div
                                        class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0">
                                        <button wire:click.stop="viewEvent({{ $event['id'] }})"
                                            class="p-1.5 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 hover:bg-blue-100 dark:hover:bg-slate-700 rounded transition-colors"
                                            title="View details">
                                            👁️
                                        </button>
                                        <button wire:click.stop="deleteEvent({{ $event['id'] }})"
                                            wire:confirm="Delete this event?"
                                            class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-100 rounded transition-colors"
                                            title="Delete">
                                            🗑️
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <p class="text-gray-500 text-sm">📭 No events scheduled for this day</p>
                            </div>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>

        <!-- Event Modal -->
        @if ($showEventModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg max-w-md w-full">
                    <div
                        class="border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700 rounded-t-lg px-6 py-4 flex justify-between items-center">
                        <h5 class="font-semibold text-gray-900 dark:text-white">
                            {{ $isEditingEvent ? 'Update Event' : 'Create Event' }}</h5>
                        <button wire:click="closeEventModal" type="button"
                            class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 text-2xl leading-none">
                            ×
                        </button>
                    </div>

                    <form wire:submit.prevent="saveEvent" class="p-6 space-y-4">
                        @if (session()->has('success'))
                            <div
                                class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-800 rounded-md p-4">
                                <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
                            </div>
                        @endif

                        @if (session()->has('error'))
                            <div class="bg-red-50 border border-red-200 rounded-md p-4">
                                <p class="text-sm text-red-800">{{ session('error') }}</p>
                            </div>
                        @endif

                        @if ($useCustomForm && $customFormView)
                            <!-- Custom Form View -->
                            @include($customFormView)
                        @else
                            <!-- Default Form with Configurable Fields -->

                            @if ($formFields['title'] ?? true)
                                <div class="space-y-3 pb-4 border-b border-gray-200 dark:border-slate-700">
                                    <h6
                                        class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                        Basic
                                        Information</h6>
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">📌
                                            Event Title
                                            <span class="text-red-500">*</span></label>
                                        <input wire:model="eventForm.title" type="text"
                                            class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                            placeholder="Enter event title" required>
                                        @error('eventForm.title')
                                            <small class="text-red-600 text-xs mt-1">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            @if (
                                ($formFields['start_date'] ?? true) ||
                                    ($formFields['end_date'] ?? true) ||
                                    ($formFields['start_time'] ?? true) ||
                                    ($formFields['end_time'] ?? true) ||
                                    ($formFields['is_all_day'] ?? true))
                                <div class="space-y-3 pb-4 border-b border-gray-200 dark:border-slate-700">
                                    <h6
                                        class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                        📅 Date &
                                        Time</h6>

                                    @if (($formFields['start_date'] ?? true) || ($formFields['end_date'] ?? true))
                                        <div class="grid grid-cols-2 gap-3">
                                            @if ($formFields['start_date'] ?? true)
                                                <div>
                                                    <label
                                                        class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Start
                                                        Date <span class="text-red-500">*</span></label>
                                                    <input wire:model="eventForm.start_date" type="date"
                                                        class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                                                        required>
                                                    @error('eventForm.start_date')
                                                        <small
                                                            class="text-red-600 text-xs mt-1">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            @endif
                                            @if ($formFields['end_date'] ?? true)
                                                <div>
                                                    <label
                                                        class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">End
                                                        Date <span class="text-red-500">*</span></label>
                                                    <input wire:model="eventForm.end_date" type="date"
                                                        class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                                                        required>
                                                    @error('eventForm.end_date')
                                                        <small
                                                            class="text-red-600 text-xs mt-1">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($formFields['is_all_day'] ?? true)
                                        <div
                                            class="flex items-center gap-2 py-2 px-3 bg-gray-50 dark:bg-slate-700 rounded-md">
                                            <input wire:model.live="eventForm.is_all_day" type="checkbox"
                                                id="allDayCheck"
                                                class="w-4 h-4 rounded border-gray-300 dark:border-slate-600 cursor-pointer text-blue-600 dark:accent-blue-500">
                                            <label for="allDayCheck"
                                                class="text-sm text-gray-700 dark:text-gray-300 cursor-pointer font-medium">
                                                All Day Event
                                            </label>
                                        </div>
                                    @endif

                                    @if (($formFields['start_time'] ?? true) || ($formFields['end_time'] ?? true))
                                        @if (!($eventForm['is_all_day'] ?? false))
                                            <div class="grid grid-cols-2 gap-3">
                                                @if ($formFields['start_time'] ?? true)
                                                    <div>
                                                        <label
                                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Start
                                                            Time</label>
                                                        <input wire:model="eventForm.start_time" type="time"
                                                            class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm">
                                                    </div>
                                                @endif
                                                @if ($formFields['end_time'] ?? true)
                                                    <div>
                                                        <label
                                                            class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">End
                                                            Time</label>
                                                        <input wire:model="eventForm.end_time" type="time"
                                                            class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm">
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endif

                            @if (
                                ($formFields['location'] ?? true) ||
                                    ($formFields['description'] ?? true) ||
                                    ($formFields['color'] ?? true) ||
                                    ($formFields['reminder_minutes'] ?? false))
                                <div class="space-y-3 pb-4 border-b border-gray-200 dark:border-slate-700">
                                    <h6
                                        class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                        ✨ Event
                                        Details</h6>

                                    @if ($formFields['location'] ?? true)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">📍
                                                Location</label>
                                            <input wire:model="eventForm.location" type="text"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                                placeholder="Enter location">
                                        </div>
                                    @endif

                                    @if ($formFields['description'] ?? true)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">📝
                                                Description</label>
                                            <textarea wire:model="eventForm.description"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                                rows="2" placeholder="Enter event description"></textarea>
                                        </div>
                                    @endif

                                    @if ($formFields['color'] ?? true)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-2">🎨
                                                Color</label>
                                            <div class="grid grid-cols-4 gap-2">
                                                @foreach ($colorOptions as $color)
                                                    <button type="button"
                                                        wire:click="$set('eventForm.color', '{{ $color }}')"
                                                        class="{{ $eventForm['color'] === $color ? 'ring-2 ring-offset-2 ring-gray-400 shadow-lg' : 'opacity-75 hover:opacity-100' }} py-2 px-2 rounded-md font-medium transition-all text-white text-xs font-bold"
                                                        style="background-color: {{ match ($color) {
                                                            'blue' => '#3b82f6',
                                                            'red' => '#ef4444',
                                                            'green' => '#10b981',
                                                            'yellow' => '#f59e0b',
                                                            'purple' => '#a855f7',
                                                            'pink' => '#ec4899',
                                                            'orange' => '#f97316',
                                                            default => '#3b82f6',
                                                        } }};">
                                                        {{ ucfirst($color) }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if ($formFields['reminder_minutes'] ?? false)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">🔔
                                                Reminder
                                                (minutes before)</label>
                                            <input wire:model="eventForm.reminder_minutes" type="number"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                                placeholder="15" min="0">
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if (($formFields['organizer'] ?? false) || ($formFields['guest_list'] ?? false))
                                <div class="space-y-3 pb-4">
                                    <h6
                                        class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                        👥 Guests
                                        & Organizer</h6>

                                    @if ($formFields['organizer'] ?? false)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Organizer</label>
                                            <input wire:model="eventForm.organizer" type="text"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                                placeholder="Organizer name">
                                        </div>
                                    @endif

                                    @if ($formFields['guest_list'] ?? false)
                                        <div>
                                            <label
                                                class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Guest
                                                List</label>
                                            <textarea wire:model="eventForm.guest_list"
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm placeholder-gray-500 dark:placeholder-gray-400"
                                                rows="2" placeholder="Guest emails (one per line)"></textarea>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endif

                        <div class="flex gap-2 justify-end pt-4">
                            <button wire:click="closeEventModal" type="button"
                                class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-md hover:bg-gray-50 dark:hover:bg-slate-600 transition-colors">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 rounded-md transition-colors">
                                {{ $isEditingEvent ? 'Update Event' : 'Create Event' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- View Event Modal -->
        @if ($showViewModal && $viewingEventId)
            @php
                $event = \Developerawam\Calender\Models\Event::find($viewingEventId);
            @endphp
            <div class="fixed inset-0 bg-black bg-opacity-50 z-40"></div>
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-md w-full overflow-hidden">
                    <!-- Header with Color Bar -->
                    <div class="h-1" style="background-color: {{ $event->getDisplayColor() }}"></div>

                    <div
                        class="px-6 py-5 flex justify-between items-start bg-gradient-to-r from-blue-50 dark:from-slate-700 to-transparent border-b border-gray-100 dark:border-slate-700">
                        <div class="flex-1 min-w-0 pr-4">
                            <div class="flex items-center gap-2 mb-2">
                                <h5 class="font-bold text-gray-900 dark:text-white text-lg truncate">
                                    {{ $event->title }}</h5>
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap"
                                    style="background-color: {{ $event->getDisplayColor() }}20; color: {{ $event->getDisplayColor() }};">
                                    {{ ucfirst($event->color) }}
                                </span>
                            </div>
                            @if ($event->description)
                                <p class="text-sm text-gray-600 dark:text-gray-400 truncate">{{ $event->description }}
                                </p>
                            @endif
                        </div>
                        <button wire:click="closeViewModal" type="button"
                            class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 text-2xl leading-none flex-shrink-0">
                            ×
                        </button>
                    </div>

                    <div class="p-6 space-y-5">
                        @if ($event)
                            <!-- Date & Time Section -->
                            <div class="space-y-3 pb-4 border-b border-gray-100 dark:border-slate-700">
                                <h6
                                    class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                    📅 Date & Time
                                </h6>

                                <div class="bg-gray-50 dark:bg-slate-700 rounded-lg p-4">
                                    @if ($event->is_all_day)
                                        <div class="mb-3">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-300">
                                                📌 All Day Event
                                            </span>
                                        </div>
                                    @endif

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mb-1">Start
                                            </p>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ \Carbon\Carbon::parse($event->start_date)->format('M d') }}
                                            </p>
                                            @if (!$event->is_all_day && $event->start_time)
                                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                                    {{ $event->start_time }}</p>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mb-1">End
                                            </p>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ \Carbon\Carbon::parse($event->end_date)->format('M d') }}
                                            </p>
                                            @if (!$event->is_all_day && $event->end_time)
                                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                                    {{ $event->end_time }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if (
                                        \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') !==
                                            \Carbon\Carbon::parse($event->end_date)->format('Y-m-d'))
                                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-slate-600">
                                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                                📆 Duration:
                                                {{ \Carbon\Carbon::parse($event->start_date)->diffInDays(\Carbon\Carbon::parse($event->end_date)) + 1 }}
                                                days
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Details Section -->
                            <div class="space-y-3 pb-4 border-b border-gray-100 dark:border-slate-700">
                                <h6
                                    class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">
                                    ✨ Details</h6>

                                @if ($event->location)
                                    <div
                                        class="flex items-start gap-3 p-3 bg-blue-50 dark:bg-blue-900 dark:bg-opacity-30 rounded-lg">
                                        <span class="text-lg flex-shrink-0">📍</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Location
                                            </p>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white break-words">
                                                {{ $event->location }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($event->description)
                                    <div class="flex items-start gap-3 p-3 bg-gray-50 dark:bg-slate-700 rounded-lg">
                                        <span class="text-lg flex-shrink-0">📝</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Description
                                            </p>
                                            <p class="text-sm text-gray-700 dark:text-gray-300 line-clamp-3">
                                                {{ $event->description }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if ($event->reminder_minutes)
                                    <div
                                        class="flex items-start gap-3 p-3 bg-orange-50 dark:bg-orange-900 dark:bg-opacity-30 rounded-lg">
                                        <span class="text-lg flex-shrink-0">🔔</span>
                                        <div class="flex-1">
                                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Reminder
                                            </p>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $event->reminder_minutes }} minutes before</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($event->organizer)
                                    <div
                                        class="flex items-start gap-3 p-3 bg-purple-50 dark:bg-purple-900 dark:bg-opacity-30 rounded-lg">
                                        <span class="text-lg flex-shrink-0">👤</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Organizer
                                            </p>
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                                                {{ $event->organizer }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($event->guest_list)
                                    <div
                                        class="flex items-start gap-3 p-3 bg-green-50 dark:bg-green-900 dark:bg-opacity-30 rounded-lg">
                                        <span class="text-lg flex-shrink-0">👥</span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Guests</p>
                                            <p
                                                class="text-xs text-gray-700 dark:text-gray-300 line-clamp-2 whitespace-pre-line">
                                                {{ $event->guest_list }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Metadata Section -->
                            <div class="space-y-3 text-xs text-gray-500 dark:text-gray-400">
                                <div class="flex justify-between">
                                    <span>Created</span>
                                    <span
                                        class="font-medium text-gray-700 dark:text-gray-300">{{ $event->created_at->format('M d, Y') }}</span>
                                </div>
                                @if ($event->updated_at->format('Y-m-d') !== $event->created_at->format('Y-m-d'))
                                    <div class="flex justify-between">
                                        <span>Updated</span>
                                        <span
                                            class="font-medium text-gray-700 dark:text-gray-300">{{ $event->updated_at->format('M d, Y') }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 pt-4 border-t border-gray-200 dark:border-slate-700">
                                <button wire:click="closeViewModal" type="button"
                                    class="flex-1 px-3 py-2 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-slate-700 rounded-lg hover:bg-gray-200 dark:hover:bg-slate-600 transition-colors font-medium text-sm">
                                    Close
                                </button>
                                <button wire:click="editEvent({{ $event->id }})"
                                    class="flex-1 px-3 py-2 text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 rounded-lg transition-colors font-medium text-sm">
                                    ✏️ Edit
                                </button>
                                <button wire:click="deleteEvent({{ $event->id }})"
                                    wire:confirm="Delete this event?"
                                    class="flex-1 px-3 py-2 text-white bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800 rounded-lg transition-colors font-medium text-sm">
                                    🗑️ Delete
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .calendar-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    /* Responsive design */
    @media (max-width: 1024px) {
        .sticky {
            position: relative;
            top: 0;
        }
    }
</style>
