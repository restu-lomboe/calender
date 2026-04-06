<?php

namespace Developerawam\Calender\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use Developerawam\Calender\Utils\CalendarHelper;

class Calendar extends Component
{
    public $currentDate;
    public $year;
    public $month;
    public $calendarGrid = [];
    public $dayNames = [];
    public $selectedDate = null;
    public $events = [];

    /**
     * Mount the component
     */
    public function mount()
    {
        $this->currentDate = Carbon::now();
        $this->year = $this->currentDate->year;
        $this->month = $this->currentDate->month;
        $this->dayNames = CalendarHelper::getDayNames();

        $this->loadCalendar();
    }

    /**
     * Load the calendar grid
     */
    public function loadCalendar()
    {
        $this->calendarGrid = CalendarHelper::getCalendarGrid($this->year, $this->month);
    }

    /**
     * Go to previous month
     */
    public function previousMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->year = $date->year;
        $this->month = $date->month;
        $this->loadCalendar();
    }

    /**
     * Go to next month
     */
    public function nextMonth()
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->year = $date->year;
        $this->month = $date->month;
        $this->loadCalendar();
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
    }

    /**
     * Select a date
     */
    public function selectDate($dateString)
    {
        $this->selectedDate = $dateString;
        $this->dispatch('dateSelected', date: $dateString);
    }

    /**
     * Get events for a specific date (hook for users to implement)
     */
    public function getEventsForDate($date)
    {
        return [];
    }

    /**
     * Get month and year display
     */
    public function getMonthYearDisplay()
    {
        return CalendarHelper::getMonthYear($this->year, $this->month);
    }

    public function render()
    {
        $uiFramework = config('calender.ui_framework', 'tailwind');
        $viewName = $uiFramework === 'tailwind'
            ? 'calender::livewire.calendar-tailwind'
            : 'calender::livewire.calendar-bootstrap';

        return view($viewName, [
            'calendarGrid' => $this->calendarGrid,
            'dayNames' => $this->dayNames,
            'monthYear' => $this->getMonthYearDisplay(),
            'selectedDate' => $this->selectedDate,
        ]);
    }
}
