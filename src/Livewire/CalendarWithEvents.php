<?php

namespace Developerawam\Calender\Livewire;

use Carbon\Carbon;
use Developerawam\Calender\Models\Event;
use Developerawam\Calender\Utils\CalendarHelper;
use Livewire\Component;

class CalendarWithEvents extends Component
{
    public $currentDate;

    public $year;

    public $month;

    public $calendarGrid = [];

    public $dayNames = [];

    public $selectedDate = null;

    public $events = [];

    public $dayEvents = [];

    public $searchQuery = '';

    public $searchResults = [];

    public $viewType = 'month'; // month, week, day

    public $showEventModal = false;

    public $showViewModal = false;

    public $showDeleteModal = false;

    public $deletingEventId = null;

    public $deletingEventTitle = '';

    public $isEditingEvent = false;

    public $viewingEventId = null;

    public $draggedEventId = null;

    public $eventForm = [
        'title' => '',
        'description' => '',
        'start_date' => '',
        'end_date' => '',
        'start_time' => '',
        'end_time' => '',
        'color' => 'blue',
        'is_all_day' => false,
        'location' => '',
        'reminder_minutes' => null,
        'organizer' => '',
        'guest_list' => '',
    ];

    public $useCustomForm = null;

    public $customFormView = null;

    /**
     * Get the Event model class from config
     */
    protected function getEventModel()
    {
        $modelClass = config('calender.event_model', 'Developerawam\Calender\Models\Event');

        return new $modelClass;
    }

    /**
     * Mount the component
     *
     * @param  bool|null  $useCustomForm  Whether to use custom form (false by default)
     * @param  string|null  $customFormView  Path to custom form view (null by default)
     */
    public function mount($useCustomForm = false, $customFormView = null)
    {
        $this->currentDate = Carbon::now();
        $this->year = $this->currentDate->year;
        $this->month = $this->currentDate->month;
        $this->dayNames = CalendarHelper::getDayNames();

        // Set custom form settings from parameters
        $this->useCustomForm = $useCustomForm;
        $this->customFormView = $customFormView;

        $this->loadCalendar();
        $this->loadEvents();
    }

    /**
     * Load the calendar grid
     */
    public function loadCalendar()
    {
        $this->calendarGrid = CalendarHelper::getCalendarGrid($this->year, $this->month);
    }

    /**
     * Load events for the current month
     */
    public function loadEvents()
    {
        $startDate = Carbon::create($this->year, $this->month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $events = Event::getEventsForRange($startDate, $endDate);

        // Convert to array and include computed display color
        $this->events = $events->map(function ($event) {
            $eventArray = $event->toArray();
            $eventArray['display_color'] = $event->getDisplayColor();

            return $eventArray;
        })->toArray();
    }

    /**
     * Get events for a specific date
     */
    public function getEventsForDate($dateString)
    {
        return array_filter($this->events, function ($event) use ($dateString) {
            $startDate = Carbon::parse($event['start_date'])->toDateString();
            $endDate = Carbon::parse($event['end_date'])->toDateString();

            return $startDate <= $dateString && $endDate >= $dateString;
        });
    }

    /**
     * Previous month
     */
    public function previousMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->year = $date->year;
        $this->month = $date->month;
        $this->loadCalendar();
        $this->loadEvents();
    }

    /**
     * Next month
     */
    public function nextMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->year = $date->year;
        $this->month = $date->month;
        $this->loadCalendar();
        $this->loadEvents();
    }

    /**
     * Go to today
     */
    public function today()
    {
        $now = Carbon::now();
        $this->year = $now->year;
        $this->month = $now->month;
        $this->loadCalendar();
        $this->loadEvents();
    }

    /**
     * Select a date
     */
    public function selectDate($dateString)
    {
        $this->selectedDate = $dateString;
        $this->dayEvents = $this->getEventsForDate($dateString);
        $this->eventForm['start_date'] = $dateString;
        $this->eventForm['end_date'] = $dateString;
    }

    /**
     * Open new event modal
     */
    public function openNewEvent()
    {
        $this->cancelDelete();
        $this->resetValidation();
        $this->isEditingEvent = false;
        $this->viewingEventId = null;
        $this->showViewModal = false;
        $this->showEventModal = true;
        $this->eventForm = [
            'title' => '',
            'description' => '',
            'start_date' => $this->selectedDate ?? Carbon::now()->toDateString(),
            'end_date' => $this->selectedDate ?? Carbon::now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'color' => 'blue',
            'is_all_day' => false,
            'location' => '',
            'reminder_minutes' => null,
            'organizer' => '',
            'guest_list' => '',
        ];
    }

    /**
     * Close event modal
     */
    public function closeEventModal()
    {
        $this->showEventModal = false;
        $this->isEditingEvent = false;
        $this->viewingEventId = null;
        $this->resetValidation();
    }

    /**
     * Reset event form
     */
    public function resetEventForm()
    {
        $this->eventForm = [
            'title' => '',
            'description' => '',
            'start_date' => $this->selectedDate ?? Carbon::now()->toDateString(),
            'end_date' => $this->selectedDate ?? Carbon::now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'color' => 'blue',
            'is_all_day' => false,
            'location' => '',
            'reminder_minutes' => null,
            'organizer' => '',
            'guest_list' => '',
        ];
    }

    /**
     * Normalise the form data before persisting.
     *
     * The reminder column is NOT NULL on older installs and the reminder field
     * is optional in the UI, so an empty value is stored as 0 ("no reminder").
     */
    protected function eventFormData(): array
    {
        $data = $this->eventForm;

        $reminder = $data['reminder_minutes'] ?? null;
        $data['reminder_minutes'] = ($reminder === null || $reminder === '') ? 0 : (int) $reminder;

        $data['organizer'] = filled($data['organizer'] ?? null) ? $data['organizer'] : null;
        $data['guest_list'] = filled($data['guest_list'] ?? null) ? $data['guest_list'] : null;

        return $data;
    }

    /**
     * Save event
     */
    public function saveEvent()
    {
        $this->validate([
            'eventForm.title' => 'required|string|max:255',
            'eventForm.start_date' => 'required|date',
            'eventForm.end_date' => 'required|date|after_or_equal:eventForm.start_date',
        ]);

        try {
            if ($this->isEditingEvent) {
                // Update existing event
                $this->updateEvent();
            } else {
                // Create new event
                Event::create($this->eventFormData());

                // Reset form and close modal
                $this->resetEventForm();
                $this->closeEventModal();
                $this->loadEvents();
                $this->dispatch('eventCreated');

                // Show success message
                session()->flash('success', 'Event created successfully!');
            }

        } catch (\Exception $e) {
            \Log::error('Error saving event: '.$e->getMessage());
            \Log::error('Stack trace: '.$e->getTraceAsString());

            session()->flash('error', 'Error saving event: '.$e->getMessage());
        }
    }

    /**
     * Open the delete confirmation dialog.
     */
    public function confirmDelete($eventId)
    {
        $this->cancelDelete();

        try {
            $event = Event::find($eventId);

            if (! $event) {
                session()->flash('error', 'Event not found!');

                return;
            }

            $this->deletingEventId = $event->id;
            $this->deletingEventTitle = $event->title;
            $this->showDeleteModal = true;
        } catch (\Exception $e) {
            \Log::error('Error preparing event deletion: '.$e->getMessage());
            session()->flash('error', 'Error preparing event deletion: '.$e->getMessage());
        }
    }

    /**
     * Close the delete confirmation dialog.
     */
    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deletingEventId = null;
        $this->deletingEventTitle = '';
    }

    /**
     * Delete the event selected in the confirmation dialog.
     */
    public function deleteEvent($eventId = null)
    {
        $eventId = $eventId ?? $this->deletingEventId;

        if (! $eventId) {
            session()->flash('error', 'No event selected.');
            $this->cancelDelete();

            return;
        }

        try {
            $event = Event::find($eventId);

            if ($event) {
                $event->delete();
                $this->loadEvents();

                // Refresh dayEvents if a date is selected
                if ($this->selectedDate) {
                    $this->dayEvents = $this->getEventsForDate($this->selectedDate);
                }

                // Close the detail modal if the deleted event was being viewed
                if ((int) $this->viewingEventId === (int) $eventId) {
                    $this->closeViewModal();
                }

                // Refresh search results so deleted items disappear immediately
                if (! empty($this->searchQuery)) {
                    $this->searchEvents();
                }

                $this->dispatch('eventDeleted');
                session()->flash('success', 'Event deleted successfully!');
            } else {
                session()->flash('error', 'Event not found!');
            }
        } catch (\Exception $e) {
            \Log::error('Error deleting event: '.$e->getMessage());
            session()->flash('error', 'Error deleting event: '.$e->getMessage());
        } finally {
            $this->cancelDelete();
        }
    }

    /**
     * View event details
     */
    public function viewEvent($eventId)
    {
        try {
            $this->cancelDelete();
            $event = Event::find($eventId);
            if ($event) {
                $this->viewingEventId = $eventId;
                $this->isEditingEvent = false;
                $this->showViewModal = true;
            } else {
                session()->flash('error', 'Event not found!');
            }
        } catch (\Exception $e) {
            \Log::error('Error viewing event: '.$e->getMessage());
            session()->flash('error', 'Error viewing event: '.$e->getMessage());
        }
    }

    /**
     * Edit event
     */
    public function editEvent($eventId)
    {
        try {
            $this->cancelDelete();
            $event = Event::find($eventId);
            if ($event) {
                $this->viewingEventId = $eventId;
                $this->isEditingEvent = true;

                // Format dates properly for input fields (Y-m-d format)
                $startDate = $event->start_date instanceof Carbon
                    ? $event->start_date->format('Y-m-d')
                    : Carbon::parse($event->start_date)->format('Y-m-d');

                $endDate = $event->end_date instanceof Carbon
                    ? $event->end_date->format('Y-m-d')
                    : Carbon::parse($event->end_date)->format('Y-m-d');

                $this->eventForm = [
                    'title' => $event->title,
                    'description' => $event->description,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'start_time' => $event->start_time,
                    'end_time' => $event->end_time,
                    'color' => $event->color,
                    'is_all_day' => (bool) $event->is_all_day,
                    'location' => $event->location,
                    'reminder_minutes' => $event->reminder_minutes,
                    'organizer' => $event->organizer,
                    'guest_list' => is_array($event->guest_list)
                        ? implode(', ', $event->guest_list)
                        : $event->guest_list,
                ];
                $this->showViewModal = false;
                $this->showEventModal = true;
            } else {
                session()->flash('error', 'Event not found!');
            }
        } catch (\Exception $e) {
            \Log::error('Error editing event: '.$e->getMessage());
            session()->flash('error', 'Error editing event: '.$e->getMessage());
        }
    }

    /**
     * Update event
     */
    public function updateEvent()
    {
        $this->validate([
            'eventForm.title' => 'required|string|max:255',
            'eventForm.start_date' => 'required|date',
            'eventForm.end_date' => 'required|date|after_or_equal:eventForm.start_date',
        ]);

        try {
            $event = Event::find($this->viewingEventId);
            if ($event) {
                $event->update($this->eventFormData());

                // Reset and close modal
                $this->resetEventForm();
                $this->closeEventModal();
                $this->viewingEventId = null;
                $this->isEditingEvent = false;
                $this->loadEvents();

                // Refresh dayEvents if a date is selected
                if ($this->selectedDate) {
                    $this->dayEvents = $this->getEventsForDate($this->selectedDate);
                }

                $this->dispatch('eventUpdated');

                // Show success message
                session()->flash('success', 'Event updated successfully!');
            } else {
                session()->flash('error', 'Event not found!');
            }
        } catch (\Exception $e) {
            \Log::error('Error updating event: '.$e->getMessage());
            \Log::error('Stack trace: '.$e->getTraceAsString());

            session()->flash('error', 'Error updating event: '.$e->getMessage());
        }
    }

    /**
     * Close view modal
     */
    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->viewingEventId = null;
    }

    /**
     * Drop event on a new date
     */
    public function dropEventOnDate($eventId, $newDate)
    {
        try {
            $event = Event::find($eventId);
            if ($event) {
                // Calculate the date difference
                $currentStartDate = Carbon::parse($event->start_date);
                $currentEndDate = Carbon::parse($event->end_date);
                $newStartDate = Carbon::parse($newDate);

                // Calculate the duration in days
                $duration = $currentStartDate->diffInDays($currentEndDate);

                // Calculate new end date
                $newEndDate = $newStartDate->copy()->addDays($duration);

                // Ensure start_date is never greater than end_date
                if ($newStartDate > $newEndDate) {
                    // Swap dates if they're reversed
                    $temp = $newStartDate;
                    $newStartDate = $newEndDate;
                    $newEndDate = $temp;
                }

                // Update the event dates
                $event->update([
                    'start_date' => $newStartDate->toDateString(),
                    'end_date' => $newEndDate->toDateString(),
                ]);

                \Log::info("Event {$eventId} moved from {$currentStartDate->toDateString()}-{$currentEndDate->toDateString()} to {$newStartDate->toDateString()}-{$newEndDate->toDateString()}");

                // Reload events and clear drag state
                $this->draggedEventId = null;
                $this->loadEvents();
                session()->flash('success', 'Event moved successfully!');

            } else {
                session()->flash('error', 'Event not found!');
            }
        } catch (\Exception $e) {
            \Log::error('Error moving event: '.$e->getMessage());
            session()->flash('error', 'Error moving event: '.$e->getMessage());
        }
    }

    /**
     * Set dragged event
     */
    public function setDraggedEvent($eventId)
    {
        $this->draggedEventId = $eventId;
    }

    /**
     * Get month and year display
     */
    /**
     * Update the selected month
     */
    public function updateMonth($newMonth)
    {
        $this->month = intval($newMonth);
        $this->loadCalendar();
        $this->loadEvents();
        $this->selectedDate = null;
        $this->dayEvents = [];
    }

    /**
     * Update the selected year
     */
    public function updateYear($newYear)
    {
        $this->year = intval($newYear);
        $this->loadCalendar();
        $this->loadEvents();
        $this->selectedDate = null;
        $this->dayEvents = [];
    }

    /**
     * Get available years (current year ± 10 years)
     */
    public function getAvailableYears()
    {
        $currentYear = Carbon::now()->year;
        $years = [];
        for ($i = $currentYear - 10; $i <= $currentYear + 10; $i++) {
            $years[] = $i;
        }

        return $years;
    }

    /**
     * Search events globally across all events in database
     */
    public function searchEvents()
    {
        if (empty($this->searchQuery)) {
            $this->searchResults = [];

            return;
        }

        $query = trim($this->searchQuery);

        // Search all events in the database globally
        try {
            $this->searchResults = Event::where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('location', 'like', "%{$query}%");
            })
                ->orderBy('start_date', 'asc')
                ->get()
                ->map(function (Event $event) {
                    return array_merge($event->toArray(), [
                        'display_color' => $event->getDisplayColor(),
                    ]);
                })
                ->all();
        } catch (\Exception $e) {
            \Log::error('Error searching events: '.$e->getMessage());
            $this->searchResults = [];
        }
    }

    /**
     * Re-run the search whenever the search field changes.
     */
    public function updatedSearchQuery(): void
    {
        $this->searchEvents();
    }

    /**
     * Clear search
     */
    public function clearSearch()
    {
        $this->searchQuery = '';
        $this->searchResults = [];
    }

    public function getMonthYearDisplay()
    {
        return CalendarHelper::getMonthYear($this->year, $this->month);
    }

    public function render()
    {
        return view('calender::livewire.calendar-with-events', [
            'calendarGrid' => $this->calendarGrid,
            'dayNames' => $this->dayNames,
            'monthYear' => $this->getMonthYearDisplay(),
            'selectedDate' => $this->selectedDate,
            'dayEvents' => $this->dayEvents,
            'searchResults' => $this->searchResults,
            'searchQuery' => $this->searchQuery,
            'colorOptions' => ['blue', 'red', 'green', 'yellow', 'purple', 'pink', 'orange'],
            'availableYears' => $this->getAvailableYears(),
            'months' => [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
            ],
            'formFields' => config('calender.form_fields', [
                'title' => true,
                'description' => true,
                'start_date' => true,
                'end_date' => true,
                'start_time' => true,
                'end_time' => true,
                'is_all_day' => true,
                'location' => true,
                'color' => true,
                'reminder_minutes' => false,
                'organizer' => false,
                'guest_list' => false,
            ]),
            'useCustomForm' => $this->useCustomForm,
            'customFormView' => $this->customFormView,
        ]);
    }
}
