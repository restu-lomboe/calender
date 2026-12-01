<?php

namespace Developerawam\Calender\Utils;

use Carbon\Carbon;

class CalendarHelper
{
    /**
     * Get the calendar grid for a given month
     *
     * @param  int  $year
     * @param  int  $month
     * @return array
     */
    public static function getCalendarGrid($year, $month)
    {
        $firstDay = Carbon::create($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();

        $grid = [];

        // Add empty days at the start if the month doesn't start on Sunday
        $startDayOfWeek = $firstDay->dayOfWeek; // 0 = Sunday, 6 = Saturday

        // Add previous month's days
        for ($i = $startDayOfWeek - 1; $i >= 0; $i--) {
            $grid[] = [
                'date' => $firstDay->copy()->subDays($i + 1),
                'isCurrentMonth' => false,
                'isToday' => false,
            ];
        }

        // Add current month's days
        $currentDate = $firstDay->copy();
        while ($currentDate->lessThanOrEqualTo($lastDay)) {
            $grid[] = [
                'date' => $currentDate->copy(),
                'isCurrentMonth' => true,
                'isToday' => $currentDate->isToday(),
            ];
            $currentDate->addDay();
        }

        // Add remaining days from next month
        $daysToAdd = 42 - count($grid); // 6 weeks * 7 days
        $nextDate = $lastDay->copy()->addDay();
        for ($i = 0; $i < $daysToAdd; $i++) {
            $grid[] = [
                'date' => $nextDate->copy(),
                'isCurrentMonth' => false,
                'isToday' => false,
            ];
            $nextDate->addDay();
        }

        // Group by weeks
        return array_chunk($grid, 7);
    }

    /**
     * Get the month and year display string
     *
     * @param  int  $year
     * @param  int  $month
     * @param  string  $format
     * @return string
     */
    public static function getMonthYear($year, $month, $format = 'F Y')
    {
        return Carbon::create($year, $month, 1)->format($format);
    }

    /**
     * Get day names for the header (Sun, Mon, Tue, etc)
     *
     * @return array
     */
    public static function getDayNames()
    {
        return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    }

    /**
     * Get full day names
     *
     * @return array
     */
    public static function getFullDayNames()
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    }
}
