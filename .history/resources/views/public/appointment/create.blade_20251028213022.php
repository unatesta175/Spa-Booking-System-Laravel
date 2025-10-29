<x-public.layout title="Appointment">

    @push('style')
        <!-- Include CSS CDN links here -->
        <link rel="stylesheet" href="{{ asset('vendors\flatpickr\flatpickr.min.css') }}">
        <style>
            /* Tooltip container */
            .tooltip {
                font-size: 14px;
                /* Adjust font size */
                max-width: 250px;
                /* Set maximum width */
            }

            /* Tooltip arrow */
            .tooltip .arrow:before {
                border-top-color: #007bff !important;
                /* Set arrow color */
            }

            /* Tooltip title */
            .tooltip .tooltip-inner {
                background-color: #007bff;
                /* Set tooltip background color */
                color: #fff;
                /* Set tooltip text color */
                border-radius: 4px;
                /* Set border radius */
                padding: 8px 12px;
                /* Set padding */
            }

            .btns.selected {
                background-color: #4CAF50;
                /* Darker green for selected timeslot */
                color: white;
                border: 3px solid #4CAF50;
                /* Matching border for clarity */
            }

            .baby {

                width: 100% !important;
            }

            .alert {
                font-family: 'Gilroymedium', !important;
                font-size: 1.7rem !important;
            }


            .btn-success {
                color: #fff !important;
                background-color: #15c271 !important;
                border-color: #198754 !important;

            }

            .btns {
                display: inline-block;
                font-weight: 600;
                color: #fff;
                text-align: center;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 5px;
                margin: 0 0px;
                transition: background-color 0.3s ease;
                font-family: 'Gilroymedium', !important;
                font-size: 1.3rem !important;
            }



            .btns.baby.btn-success:hover {
                background-color: #28a745 !important;
                /* Change to a darker shade of green */
            }



            .form-group {
                flex: 0 0 calc(25% - 20px);
                /* Set the width of each button container to 50% */
                margin: 0px;
                /* Adjust margin as needed */
                white-space: nowrap;
            }

            .timeslots-container {
                display: flex;
                /* Use flexbox layout */
                flex-wrap: wrap;
                /* Allow items to wrap to the next line */
                justify-content: center;
                /* Center items horizontally */
                border: 1.75px solid #eee;
                /* Adding a black border */
                margin-bottom: 10px;
                /* Maintaining existing bottom margin */
                max-height: 400px;
                /* Maximum height */
                overflow-y: auto;
                /* Allow vertical scrolling */
                overflow-x: hidden;
                /* Hide horizontal scroll */
                padding: 0px;
                /* Add padding inside the border */
                border-radius: 10px;
                /* Optional: Adds rounded corners to the border */
            }
        </style>
    @endpush

    @push('special-script')
    @endpush

    <!-- Header -->
    <section class="pt-2 pb-9">
        <div class="container-small">
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Appointment</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Appointment</h2>
                </div>

            </div>

            <div class="col-12 col-lg-12 mb-6">
                <div class="card h-200">
                    <div class="card-body">
                        <div class="border-bottom border-dashed mb-2">
                            <h4 class="mb-3">Book an appointment<span
                                    class="fas fa-edit fs-9 ms-3 text-body-quaternary"></span></h4>
                        </div>
                        <div class="row mb-2 pt-5">

                            <div class="col-md-4 col-sm-6 ">
                                <form id="registration_form" action="/appointments" method="post">
                                    @csrf

                                    <input readonly hidden name="client" type="text" id="client"
                                        value="{{ Auth::user()->id }}">
                                    <x-form.input name="serviceName" title="Package" type="text" :disabled="true"
                                        value="{{ $service->name }}" />





                                    <input readonly hidden name="service" id="service" type="text"
                                        value="{{ $service->id }}">

                                    <x-form.input name="duration" title="Duration" type="text" :disabled="true"
                                        value="{{ $service->getFormattedDurationAttribute() }}" />

                                    {{-- Date input --}}
                                    <x-form.input name="date" title="Date" type="date" />




                                    @php
                                        // Fetch staff members from the database
                                        $staffs = App\Models\User::whereIn('role', ['Staff', 'Manager'])
                                            ->orderBy('name', 'asc')
                                            ->get();
                                    @endphp
                                    {{-- must be hardcoded for staff --}}
                                    <div class="form-group row">
                                        <label for="staff" class="col-sm-4 col-form-label">Staff</label>
                                        <div class="col-sm-8">
                                            <select class="form-control" name="staff" id="staff">
                                                <option value="">-- Select Therapist --</option>
                                                @foreach ($staffs as $staff)
                                                    <option value="{{ $staff->id }}"
                                                        {{ old('staff') == $staff->id ? 'selected' : '' }}>
                                                        {{ $staff->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('staff')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="timeslot" class="col-sm-4 col-form-label">Time Slot</label>

                                        <div class="col-sm-8">
                                            <input readonly class="form-control @error('timeslot') is-invalid @enderror"
                                                type="text" name="timeslot" id="timeslotz" placeholder="Time slot"
                                                value="{!! old('timeslot') !!}">
                                            <x-form.error name="timeslot" />
                                        </div>
                                    </div>

                                    <div class="row" id="details"></div>

                                    <input hidden id="endtime" name="endtime">
                                    <input hidden id="starttime" name="starttime">





                            </div>
                            <div class="col-md-8 col-sm-6" id='timeslot_div'>


                                <p id="selectedDate" class="text-center fw-bold fs-8 text-body-tertiary">
                                    Please choose date of appointment and therapist to see available timeslot</p>
                                <!-- Display message for selecting date and staff -->
                                <div class="timeslots-container">
                                    <div class='m-3 alert alert-light'>
                                        <h1 class="alert-light text-body-tertiary fs-7">Available appointment time slot
                                            will be
                                            shown here
                                        </h1>
                                    </div> <!-- Display default message -->
                                </div>
                            </div>

                            <div class="text-end mt-3"><button type="button" id="Submit" class="btn btn-primary px-7">
                                <span class="fas fa-calendar-check me-2"></span>Confirm Book
                            </button>
                            </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>
    @push('script')
        <script src="{{ asset('assets/js/flatpickr.js') }}"></script>
        <script src="{{ asset('assets/js/flatpickr-input.js') }}"></script>
        <script type="text/javascript">
            $(document).ready(function() {

                $("#date").on('input', function() {
                    $("#staff").val('').change();

                });



                $('#staff').on('change', function() {

                    var staffv = $(this).val();
                    var servicev = $("#service").val();
                    var clientv = $("#client").val();
                    var datev = $("#date").val(); // Get date input value

                    $.ajax({
                        url: "/get-appointment-details", // The route to your indexPublic function
                        method: 'GET',
                        data: {
                            servicev1: servicev,
                            clientv1: clientv,
                            staffv1: staffv
                        },
                        success: function(data) {

                            $('#details').html(data);
                        },
                        error: function(xhr) {
                            console.error("An error occurred: " + xhr.status + " " + xhr
                                .statusText);
                        }

                    });

                    var durationv = $("#duration").val();
                    var servicev = $("#service").val();

                    if (servicev && datev !== "Date" && staffv !== "-- Select Therapist --" && durationv) {
                        $.ajax({
                            url: "/get-appointment-timeslots", // The route to your indexPublic function
                            method: 'GET',
                            data: {
                                service: servicev,
                                staff: staffv,
                                date: datev,
                                duration: durationv
                            },
                            success: function(data) {
                                console.log(data);
                                $('#timeslot_div').html(data);
                            },
                            error: function(xhr) {
                                console.error("An error occurred: " + xhr.status + " " + xhr
                                    .statusText);
                            }
                        });
                    } else {
                        console.warn("One or more fields are invalid. Please check your inputs.");
                    }
                });

            });
        </script>

        <script>
            $(document).ready(function() {
                $("#Submit").click(function(e) {
                    e.preventDefault();

                    // Collect form data
                    var client = parseInt($("#client").val(), 10);
                    var date = $("#date").val();
                    var staff = parseInt($("#staff").val(), 10);
                    var service = $("#service").val();
                    var duration = $("#duration").val();
                    var timeslot = $("#timeslotz").val();
                    var starttime = $("#starttime").val();
                    var endtime = $("#endtime").val();
                    var clientname = $("#clientname").val();
                    var staffname = $("#staffname").val();
                    var servicename = $("#servicename").val();

                    // Perform input validation
                    if (client === "Select User" || date === "Date" || staff === "Select Therapist" ||
                        service === "Select Treatment Package" || duration === "Duration" || starttime === "") {
                        Swal.fire({
                            title: 'Please complete all booking information.',
                            icon: 'error',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    } else {
                        var formattedDate = formatDate(date);
                        var formattedStartTime = formatTime(starttime);
                        var formattedEndTime = formatTime(endtime);

                        var bookingInfo =
                            '<div class="text-start">' +
                            '<p class="mb-2"><i class="fas fa-calendar text-primary me-2"></i><strong>Date:</strong> ' + formattedDate + '</p>' +
                            '<p class="mb-2"><i class="fas fa-user text-info me-2"></i><strong>Client:</strong> ' + clientname + '</p>' +
                            '<p class="mb-2"><i class="fas fa-user-nurse text-success me-2"></i><strong>Therapist:</strong> ' + staffname + '</p>' +
                            '<p class="mb-2"><i class="fas fa-spa text-purple me-2"></i><strong>Service:</strong> ' + servicename + '</p>' +
                            '<p class="mb-2"><i class="fas fa-clock text-warning me-2"></i><strong>Duration:</strong> ' + duration + '</p>' +
                            '<p class="mb-2"><i class="fas fa-hourglass-half text-danger me-2"></i><strong>Time Slot:</strong> ' + formattedStartTime + ' - ' + formattedEndTime + '</p>' +
                            '<p class="mb-2"><i class="fas fa-money-bill text-success me-2"></i><strong>Amount:</strong> RM 1.00</p>' +
                            '<hr class="my-3">' +
                            '<p class="text-center text-muted small mb-0">Please review the booking details above before confirming.</p>' +
                            '</div>';

                        Swal.fire({
                            title: 'Confirm Booking Details',
                            html: bookingInfo,
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: '<i class="fas fa-check-circle me-2"></i>Yes, Confirm Booking!',
                            cancelButtonText: '<i class="fas fa-times-circle me-2"></i>Cancel',
                            confirmButtonColor: '#28a745',
                            cancelButtonColor: '#dc3545',
                            width: '600px',
                            customClass: {
                                popup: 'swal-wide',
                                confirmButton: 'btn btn-success px-4',
                                cancelButton: 'btn btn-danger px-4'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "/appointments", // Laravel route for booking insertion
                                    method: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}", // Add CSRF token for Laravel
                                        client: client,
                                        date: date,
                                        staff: staff,
                                        service: service,
                                        duration: duration,
                                        timeslot: timeslot,
                                        starttime: starttime,
                                        endtime: endtime
                                    },
                                    success: function(response) {
                                        $("#registration_form")[0].reset();
                                        Swal.fire({
                                            title: 'Appointment booked! Please proceed with payment.',
                                            icon: 'success',
                                            toast: true,
                                            position: 'top-end',
                                            showConfirmButton: false,
                                            timer: 2000
                                        }).then(() => {
                                            window.location.href = '/appointment';
                                        });
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Booking error:', xhr.responseText);

                                        let errorMessage = 'Booking failed. Please try again.';

                                        // Try to get more specific error message
                                        if (xhr.responseJSON && xhr.responseJSON.message) {
                                            errorMessage = xhr.responseJSON.message;
                                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                                        }

                                        Swal.fire({
                                            title: 'Booking Failed',
                                            html: errorMessage,
                                            icon: 'error',
                                            toast: true,
                                            position: 'top-end',
                                            showConfirmButton: false,
                                            timer: 4000
                                        });
                                    }
                                });
                            } else {
                                Swal.fire({
                                    title: 'Booking cancelled.',
                                    icon: 'info',
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 3000
                                });
                            }
                        });
                    }
                });
            });

            // Function to format the date
            function formatDate(dateString) {
                var date = new Date(dateString);
                var options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                return date.toLocaleDateString('en-US', options);
            }

            // Function to format the time
            function formatTime(timeString) {
                var timeParts = timeString.split(":");
                var hour = parseInt(timeParts[0]);
                var minute = parseInt(timeParts[1]);
                var meridian = hour >= 12 ? 'PM' : 'AM';
                hour = hour % 12 || 12;
                return hour + ':' + ('0' + minute).slice(-2) + ' ' + meridian;
            }
        </script>
    @endpush



</x-public.layout>
