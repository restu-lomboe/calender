<?php

/*
 * Calender Package Configuration
 */
return [
    /*
    |--------------------------------------------------------------------------
    | Timezone
    |--------------------------------------------------------------------------
    |
    | The timezone to use for calendar calculations
    |
    */
    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Default Event Color
    |--------------------------------------------------------------------------
    |
    | The default color for new events
    | Options: blue, red, green, yellow, purple, pink, orange
    |
    */
    'default_event_color' => 'blue',

    /*
    |--------------------------------------------------------------------------
    | Days Shown in Week View
    |--------------------------------------------------------------------------
    |
    | Number of days to show in week view (typically 7)
    |
    */
    'days_shown_in_week' => 7,

    /*
    |--------------------------------------------------------------------------
    | First Day of Week
    |--------------------------------------------------------------------------
    |
    | 0 = Sunday, 1 = Monday, etc.
    |
    */
    'first_day_of_week' => 0,

    /*
    |--------------------------------------------------------------------------
    | Date Format
    |--------------------------------------------------------------------------
    |
    | Format for displaying dates in the calendar
    |
    */
    'date_format' => 'Y-m-d',

    /*
    |--------------------------------------------------------------------------
    | Time Format
    |--------------------------------------------------------------------------
    |
    | Format for displaying times in the calendar
    |
    */
    'time_format' => 'H:i',

    /*
    |--------------------------------------------------------------------------
    | Enable Guest Management
    |--------------------------------------------------------------------------
    |
    | Whether to enable guest management for events
    |
    */
    'enable_guests' => true,

    /*
    |--------------------------------------------------------------------------
    | Enable Reminders
    |--------------------------------------------------------------------------
    |
    | Whether to enable reminder functionality
    |
    */
    'enable_reminders' => true,

    /*
    |--------------------------------------------------------------------------
    | Default Reminder Time (minutes)
    |--------------------------------------------------------------------------
    |
    | Default reminder time before event starts
    |
    */
    'default_reminder_time' => 15,

    /*
    |--------------------------------------------------------------------------
    | Event Model
    |--------------------------------------------------------------------------
    |
    | Reserved for a future release. The component currently uses the
    | built-in Developerawam\Calender\Models\Event model.
    |
    */
    'event_model' => env('CALENDAR_EVENT_MODEL', 'Developerawam\Calender\Models\Event'),

    /*
    |--------------------------------------------------------------------------
    | Form Fields Configuration
    |--------------------------------------------------------------------------
    |
    | Configure which fields to display in the event form
    | Set to true/false to show/hide specific fields
    |
    */
    'form_fields' => [
        'title' => true,
        'description' => true,
        'start_date' => true,
        'end_date' => true,
        'start_time' => true,
        'end_time' => true,
        'is_all_day' => true,
        'location' => true,
        'color' => true,
        'reminder_minutes' => false,  // disabled by default
        'organizer' => false,         // disabled by default
        'guest_list' => false,        // disabled by default
    ],

];
