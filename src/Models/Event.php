<?php

namespace Developerawam\Calender\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'color',
        'is_all_day',
        'reminder_minutes',
        'location',
        'organizer',
        'guest_list',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_all_day' => 'boolean',
        'guest_list' => 'array',
    ];

    /**
     * Get events for a specific date
     */
    public static function getEventsForDate($date)
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        return self::where('start_date', '<=', $date->toDateString())
            ->where('end_date', '>=', $date->toDateString())
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get events for a date range
     */
    public static function getEventsForRange($startDate, $endDate)
    {
        $startDate = $startDate instanceof Carbon ? $startDate : Carbon::parse($startDate);
        $endDate = $endDate instanceof Carbon ? $endDate : Carbon::parse($endDate);

        return self::where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Check if event is today
     */
    public function isToday()
    {
        return $this->start_date->isToday();
    }

    /**
     * Check if event is this month
     */
    public function isThisMonth()
    {
        return $this->start_date->isCurrentMonth();
    }

    /**
     * Get full date time
     */
    public function getFullDateTime()
    {
        if ($this->is_all_day) {
            return $this->start_date->format('M d, Y');
        }

        return $this->start_date->format('M d, Y') . ' ' . $this->start_time;
    }

    /**
     * Get display color
     */
    public function getDisplayColor()
    {
        $colorMap = [
            'blue' => '#0d6efd',
            'red' => '#dc3545',
            'green' => '#198754',
            'yellow' => '#ffc107',
            'purple' => '#6f42c1',
            'pink' => '#e91e63',
            'orange' => '#fd7e14',
        ];

        return $colorMap[$this->color] ?? $colorMap['blue'];
    }
}
