<!-- Framework-agnostic calendar examples -->
<div style="max-width: 1200px; margin: 0 auto; padding: 24px 16px;">
    <header style="margin-bottom: 32px;">
        <h1 style="margin: 0 0 8px;">Calendar Package Example</h1>
        <p style="margin: 0; color: #64748b;">Interactive calendar component built with Livewire 4</p>
    </header>

    <!-- Simple Calendar -->
    <section style="margin-bottom: 40px;">
        <h2 style="margin: 0 0 16px;">Basic Calendar</h2>
        @livewire('calendar')
    </section>

    <hr style="margin: 40px 0; border: 0; border-top: 1px solid #e2e8f0;">

    <!-- Calendar with Events -->
    <section>
        <h2 style="margin: 0 0 16px;">Calendar with Events</h2>
        @livewire('calendar-with-events')
    </section>
</div>
