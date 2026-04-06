<!-- Simple Calendar Example -->
<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12">
            <h1>Calendar Package Example</h1>
            <p class="lead text-muted">Interactive calendar component built with Livewire 4</p>
        </div>
    </div>

    <!-- Simple Calendar -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <h3>Basic Calendar</h3>
            @livewire('calender::calendar')
        </div>
    </div>

    <hr class="my-5">

    <!-- Calendar with Events -->
    <div class="row">
        <div class="col-12">
            <h3>Calendar with Events</h3>
            @livewire('calender::calendar-with-events')
        </div>
    </div>
</div>
