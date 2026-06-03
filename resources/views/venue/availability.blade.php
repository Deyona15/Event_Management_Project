@extends('layouts.venue_owner')

@section('owner_content')
<style>
    /* Remove underlines from date numbers */
    .fc-daygrid-day-number {
        text-decoration: none !important;
        padding: 4px 8px !important;
        font-weight: bold;
    }

    /* Remove underlines from the Sun, Mon, etc. headers */
    .fc-col-header-cell-cushion {
        text-decoration: none !important;
    }

    /* Ensure the day cell transition is smooth */
    .fc-daygrid-day {
        transition: background-color 0.2s;
    }
</style>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h3 class="font-weight-bold">Availability Calendar: {{ $selectedVenue->name }}</h3>
        
        <div class="d-flex align-items-center">
            <label for="venueSelect" class="me-2 fw-bold">Switch Venue:</label>
            <select id="venueSelect" class="form-select w-auto" onchange="window.location.href='/venue/availability/' + this.value">
                @foreach($venues as $venue)
                    <option value="{{ $venue->id }}" {{ $selectedVenue->id == $venue->id ? 'selected' : '' }}>
                        {{ $venue->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-9">
            <div class="card shadow-sm p-3">
                <div id='calendar'></div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h5>Legend</h5>
                <hr>
                <div class="d-flex align-items-center mb-2">
                    <div style="width:20px; height:20px; background:#dc3545; border-radius:3px;" class="me-2">&nbsp;</div>
                    <span>Confirmed Booking</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div style="width:20px; height:20px; background:#ffc107; border-radius:3px;" class="me-2">&nbsp;</div>
                    <span>Pending Request</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var venueId = "{{ $selectedVenue->id }}";

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            buttonText: {
                today: 'TODAY',
                month: 'MONTH',
                week:  'WEEK'
            },
            events: '/venue/availability-data/' + venueId,
            
            eventDidMount: function(info) {
                // 1. Find the entire background square (the day cell)
                let dayCell = info.el.closest('.fc-daygrid-day');
                
                if (dayCell) {
                    // 2. Apply the background color (Red or Yellow) to the full box
                    dayCell.style.backgroundColor = info.event.backgroundColor;

                    // 3. For Confirmed (Red) boxes, make all text white for readability
                    if (info.event.backgroundColor === '#dc3545') {
                        let dateNum = dayCell.querySelector('.fc-daygrid-day-number');
                        if (dateNum) dateNum.style.color = 'white';
                        info.el.style.color = 'white';
                    }
                }

                // 4. Style the event name so it looks good inside the box
                info.el.style.background = 'transparent';
                info.el.style.border = 'none';
                info.el.style.fontWeight = 'bold';
                info.el.style.textAlign = 'center';
                info.el.style.marginTop = '10px';
                info.el.style.fontSize = '0.85em';
                
                // This ensures the title (e.g., "Wedding") is visible
                let titleEl = info.el.querySelector('.fc-event-title');
                if (titleEl) {
                    titleEl.style.whiteSpace = 'normal'; 
                }
            }
        });
        
        calendar.render();
    });
</script>
@endsection



