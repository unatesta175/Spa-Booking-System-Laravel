<div class="container">
    @if (session('msg'))
        <div class="alert alert-success">{{ session('msg') }}</div>
    @endif

    @if (!empty($request->date) && !empty($request->staff))
        @php
            $selectedDate = \Carbon\Carbon::parse($request->date);
        @endphp

        @if ($selectedDate->isTuesday())

                <p class="text-center fw-bold fs-8 text-body-tertiary">
                    You have selected a date on Tuesday which is the closing day for Lunara Spa
                </p>
                <div class="timeslots-container">
                    <div class="m-3 alert alert-light text-dark ">
                        <h1 class="alert-light text-body-tertiary fs-7">
                            No time slots available on Tuesdays.
                        </h1>
                    </div>
                </div>

        @else
            <p class="text-center fw-bold fs-8 text-body-tertiary" >
                Appointment Date: {{ $request->date }}
            </p>
            <div class="timeslots-container">
                @foreach ($timeslots as $ts)
                    @php
                        $startTime = explode(' - ', $ts['timeslot'])[0];
                    @endphp
                    <div style="margin:5px;" class="form-group m-3">
                        @if ($ts['overlap'])
                            <button class="btn btn-danger book" data-timeslot="{{ $ts['timeslot'] }}" disabled style="cursor: not-allowed; opacity: 0.6;">
                                {{ date('h:i A', strtotime($startTime)) }}
                            </button>
                        @else
                            <button class="btn btn-success book" data-timeslot="{{ $ts['timeslot'] }}">
                                {{ date('h:i A', strtotime($startTime)) }}
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    @else
        <p class="text-center fw-bold fs-8 text-body-tertiary">
            Please select appointment date and therapist to view available time slots
        </p>
        <div class="timeslots-container">
            <div class="m-3 alert alert-light">
                <h1 class="alert-light text-body-tertiary fs-7">
                    This is the area for appointment time slots.
                </h1>
            </div>
        </div>
    @endif
</div>

{{-- <!-- Hidden Inputs for Timeslot Data -->
<input type="hidden" id="timeslotz" name="timeslotz" value="">
<input type="hidden" id="starttime" name="starttime" value="">
<input type="hidden" id="endtime" name="endtime" value="">
<input type="hidden" id="durationparser" value="60"> <!-- Replace with your actual duration value --> --}}


<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        $('.book').click(function(event) {
            event.preventDefault(); // Prevent form submission if within a form

            // Check if the button is disabled
            if ($(this).is(':disabled')) {
                console.log('This time slot is not available');
                return false; // Stop execution if disabled
            }

            // Log the button click
            console.log('Button clicked:', $(this).data('timeslot'));

            // Remove selected class from all buttons
            $('.book').removeClass('selected');

            // Add selected class to the clicked button
            $(this).addClass('selected');

            // Extract the timeslot data from the button's data attribute
            const selectedTimeslot = $(this).data('timeslot');
            console.log('Selected timeslot:', selectedTimeslot);

            // Get the service duration from a hidden input or URL
            const serviceDuration = parseInt($('#durationparser').val());

            // Check if serviceDuration is a valid number
            if (!isNaN(serviceDuration)) {
                // Split the timeslot to get the start time and end time
                const [startTime, endTime] = selectedTimeslot.split(' - ');
                console.log('Start time:', startTime, 'End time:', endTime);

                // Update the timeslotz input with the selected timeslot
                $('#timeslotz').val(selectedTimeslot);
                $('#a').val(selectedTimeslot);
                // Update the endtime and starttime hidden inputs
                $('#endtime').val(endTime);
                $('#starttime').val(startTime);

                // Log the values set in hidden inputs
                console.log('Hidden inputs updated:', {
                    timeslot: $('#timeslotz').val(),
                    starttime: $('#starttime').val(),
                    endtime: $('#endtime').val()
                });
            } else {
                console.error('Invalid service duration provided.');
            }
        });

    });
</script>
