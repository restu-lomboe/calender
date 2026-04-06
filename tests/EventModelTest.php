<?php

namespace Developerawam\Calender\Tests;

use Developerawam\Calender\Models\Event;
use Carbon\Carbon;

class EventModelTest
{
    /**
     * Test creating an event
     */
    public function testCreateEvent()
    {
        $event = Event::create([
            'title' => 'Test Event',
            'start_date' => '2024-02-28',
            'end_date' => '2024-02-28',
            'color' => 'blue',
            'is_all_day' => true,
        ]);

        assert($event->id !== null);
        assert($event->title === 'Test Event');
        assert($event->is_all_day === true);
    }

    /**
     * Test getting events for a date
     */
    public function testGetEventsForDate()
    {
        Event::create([
            'title' => 'Event 1',
            'start_date' => '2024-02-28',
            'end_date' => '2024-02-28',
            'color' => 'blue',
        ]);

        Event::create([
            'title' => 'Event 2',
            'start_date' => '2024-02-28',
            'end_date' => '2024-02-28',
            'color' => 'red',
        ]);

        $events = Event::getEventsForDate('2024-02-28');
        assert(count($events) === 2);
    }

    /**
     * Test getting events for a range
     */
    public function testGetEventsForRange()
    {
        Event::create([
            'title' => 'Event 1',
            'start_date' => '2024-02-01',
            'end_date' => '2024-02-05',
            'color' => 'blue',
        ]);

        Event::create([
            'title' => 'Event 2',
            'start_date' => '2024-02-10',
            'end_date' => '2024-02-15',
            'color' => 'red',
        ]);

        $events = Event::getEventsForRange('2024-02-01', '2024-02-29');
        assert(count($events) === 2);
    }

    /**
     * Test event is today
     */
    public function testIsToday()
    {
        $event = Event::create([
            'title' => 'Today Event',
            'start_date' => Carbon::now()->toDateString(),
            'end_date' => Carbon::now()->toDateString(),
            'color' => 'blue',
        ]);

        assert($event->isToday() === true);
    }

    /**
     * Test event is this month
     */
    public function testIsThisMonth()
    {
        $event = Event::create([
            'title' => 'This Month Event',
            'start_date' => Carbon::now()->toDateString(),
            'end_date' => Carbon::now()->toDateString(),
            'color' => 'blue',
        ]);

        assert($event->isThisMonth() === true);
    }

    /**
     * Test get display color
     */
    public function testGetDisplayColor()
    {
        $event = Event::create([
            'title' => 'Blue Event',
            'start_date' => '2024-02-28',
            'end_date' => '2024-02-28',
            'color' => 'blue',
        ]);

        $color = $event->getDisplayColor();
        assert($color === '#0d6efd');
    }
}
