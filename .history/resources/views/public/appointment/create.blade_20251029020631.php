<x-public.layout title="Appointment">

    @push('style')
        <!-- Include CSS CDN links here -->
        <link rel="stylesheet" href="{{ asset('vendors\flatpickr\flatpickr.min.css') }}">
        <style>
            /* Appointment Card Styles */
            .appointment-card {
                border: none;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                border-radius: 12px;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .appointment-card:hover {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                transform: translateY(-2px);
            }

            .card-header-custom {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 1.5rem;
                border: none;
            }

            .card-header-custom h4 {
                margin: 0;
                font-weight: 600;
                display: flex;
                align-items: center;
            }

            .card-header-custom i {
                margin-right: 10px;
                font-size: 1.2rem;
            }

            /* Form Section Styling */
            .form-section {
                background: #f8f9fc;
                border-radius: 10px;
                padding: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .form-section-title {
                font-size: 0.9rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: #667eea;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
            }

            .form-section-title i {
                margin-right: 8px;
                background: #667eea;
                color: white;
                width: 28px;
                height: 28px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8rem;
            }

            /* Timeslot Section */
            .timeslot-section {
                background: white;
                border-radius: 10px;
                padding: 1.5rem;
                min-height: 500px;
                display: flex;
                flex-direction: column;
            }

            .timeslot-header {
                text-align: center;
                padding: 1rem 0;
                border-bottom: 2px dashed #e2e8f0;
                margin-bottom: 1.5rem;
            }

            .timeslot-header h5 {
                color: #4a5568;
                font-weight: 600;
                margin: 0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .timeslot-header i {
                margin-right: 8px;
                color: #667eea;
            }

            .timeslots-container {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 10px;
                max-height: 400px;
                overflow-y: auto;
                overflow-x: hidden;
                padding: 10px;
                background: #f8f9fc;
                border-radius: 8px;
            }

            .timeslots-container::-webkit-scrollbar {
                width: 8px;
            }

            .timeslots-container::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 4px;
            }

            .timeslots-container::-webkit-scrollbar-thumb {
                background: #667eea;
                border-radius: 4px;
            }

            .timeslots-container::-webkit-scrollbar-thumb:hover {
                background: #5568d3;
            }

            /* Timeslot Buttons */
            .btns {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 600;
                color: #4a5568;
                text-align: center;
                text-decoration: none;
                padding: 12px 20px;
                border-radius: 8px;
                border: 2px solid #e2e8f0;
                background: white;
                transition: all 0.3s ease;
                cursor: pointer;
                font-size: 0.9rem;
                min-width: 140px;
            }

            .btns:hover:not(:disabled) {
                border-color: #667eea;
                color: #667eea;
                transform: translateY(-2px);
                box-shadow: 0 4px 6px -1px rgba(102, 126, 234, 0.2);
            }

            .btns.selected {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border-color: #667eea;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            }

            .btns:disabled {
                background: #f7fafc;
                color: #cbd5e0;
                border-color: #e2e8f0;
                cursor: not-allowed;
                opacity: 0.6;
            }

            .baby {
                width: 100% !important;
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 3rem 2rem;
                color: #a0aec0;
            }

            .empty-state i {
                font-size: 4rem;
                color: #cbd5e0;
                margin-bottom: 1rem;
                animation: float 3s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }

            .empty-state h5 {
                color: #718096;
                font-weight: 600;
                margin-bottom: 0.5rem;
            }

            .empty-state p {
                color: #a0aec0;
                font-size: 0.9rem;
            }

            /* Confirm Button */
            .btn-confirm {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                padding: 14px 40px;
                font-weight: 600;
                letter-spacing: 0.5px;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                transition: all 0.3s ease;
            }

            .btn-confirm:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            }

            /* Form Input Enhancements */
            .form-control:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
            }

            /* Step Indicator */
            .step-indicator {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 2rem;
                padding: 1rem;
                background: white;
                border-radius: 10px;
            }

            .step {
                display: flex;
                flex-direction: column;
                align-items: center;
                flex: 1;
                position: relative;
            }

            .step-number {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #e2e8f0;
                color: #a0aec0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                margin-bottom: 0.5rem;
                transition: all 0.3s ease;
            }

            .step.active .step-number {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            }

            .step-label {
                font-size: 0.75rem;
                color: #a0aec0;
                font-weight: 500;
                text-align: center;
            }

            .step.active .step-label {
                color: #667eea;
                font-weight: 600;
            }

            .step-connector {
                height: 2px;
                background: #e2e8f0;
                flex: 1;
                margin: 0 1rem;
                position: relative;
                top: -20px;
            }

            .step.active ~ .step .step-connector {
                background: #e2e8f0;
            }

            /* Badge Styles */
            .info-badge {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                background: #edf2f7;
                border-radius: 20px;
                font-size: 0.85rem;
                color: #4a5568;
                font-weight: 500;
            }

            .info-badge i {
                margin-right: 6px;
                color: #667eea;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .form-section {
                    padding: 1rem;
                }

                .step-indicator {
                    flex-direction: column;
                    gap: 1rem;
                }

                .step-connector {
                    display: none;
                }

                .btns {
                    min-width: 100%;
                }
            }
        </style>
    @endpush

    @push('special-script')
    @endpush

    <!-- Header -->
    <section class="pt-2 pb-9">
        <div class="container-small">
            <nav class="mb-3" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Book Appointment</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-1"><i class="fas fa-calendar-plus me-2 text-primary"></i>Book an Appointment</h2>
                    <p class="text-body-tertiary mb-0">Schedule your spa treatment in a few simple steps</p>
                </div>
                <div class="col-auto">
                    <div class="info-badge">
                        <i class="fas fa-clock"></i>
                        <span>Available: 10:00 AM - 7:00 PM</span>
                    </div>
                </div>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step active" id="step-1">
                    <div class="step-number">1</div>
                    <div class="step-label">Service Details</div>
                </div>
                <div class="step-connector"></div>
                <div class="step" id="step-2">
                    <div class="step-number">2</div>
                    <div class="step-label">Select Date & Staff</div>
                </div>
                <div class="step-connector"></div>
                <div class="step" id="step-3">
                    <div class="step-number">3</div>
                    <div class="step-label">Choose Time Slot</div>
                </div>
                <div class="step-connector"></div>
                <div class="step" id="step-4">
                    <div class="step-number">4</div>
                    <div class="step-label">Confirm Booking</div>
                </div>
            </div>

            <div class="col-12 col-lg-12 mb-6">
                <div class="card appointment-card">
                    <div class="card-header-custom">
                        <h4><i class="fas fa-calendar-check"></i>Appointment Booking Form</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row mb-2">

                            <div class="col-md-5 col-sm-12">
                                <form id="registration_form" action="/appointments" method="post">
                                    @csrf

                                    <input readonly hidden name="client" type="text" id="client"
                                        value="{{ Auth::user()->id }}">
                                    <input readonly hidden name="service" id="service" type="text"
                                        value="{{ $service->id }}">

                                    <!-- Service Details Section -->
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fas fa-spa"></i>
                                            Service Information
                                        </div>
                                        <x-form.input name="serviceName" title="Package" type="text" :disabled="true"
                                            value="{{ $service->name }}" />
                                        <x-form.input name="duration" title="Duration" type="text" :disabled="true"
                                            value="{{ $service->getFormattedDurationAttribute() }}" />
                                    </div>

                                    <!-- Booking Details Section -->
                                    <div class="form-section">
                                        <div class="form-section-title">
                                            <i class="fas fa-calendar-alt"></i>
                                            Booking Details
                                        </div>
                                        {{-- Date input --}}
                                        <x-form.input name="date" title="Date" type="date" />




                                        @php
                                            // Fetch staff members from the database
                                            $staffs = App\Models\User::where('role', 'Staff')
                                                ->orderBy('name', 'asc')
                                                ->get();
                                        @endphp
                                        {{-- must be hardcoded for staff --}}
                                        <div class="form-group row">
                                            <label for="staff" class="col-sm-4 col-form-label">
                                                <i class="fas fa-user-md me-1 text-primary"></i>Therapist
                                            </label>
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
                                            <label for="timeslot" class="col-sm-4 col-form-label">
                                                <i class="fas fa-clock me-1 text-primary"></i>Time Slot
                                            </label>
                                            <div class="col-sm-8">
                                                <input readonly class="form-control @error('timeslot') is-invalid @enderror"
                                                    type="text" name="timeslot" id="timeslotz" placeholder="Select a time slot"
                                                    value="{!! old('timeslot') !!}">
                                                <x-form.error name="timeslot" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row" id="details"></div>

                                    <input hidden id="endtime" name="endtime">
                                    <input hidden id="starttime" name="starttime">

                            </div>

                            <div class="col-md-7 col-sm-12">
                                <div class="timeslot-section" id='timeslot_div'>
                                    <div class="timeslot-header">
                                        <h5><i class="fas fa-clock"></i>Available Time Slots</h5>
                                        <p id="selectedDate" class="text-body-tertiary fs-9 mb-0 mt-2">
                                            Please choose date and therapist to view available slots
                                        </p>
                                    </div>

                                    <!-- Display message for selecting date and staff -->
                                    <div class="timeslots-container">
                                        <div class='empty-state'>
                                            <i class="fas fa-calendar-alt"></i>
                                            <h5>Select Date & Therapist</h5>
                                            <p>Choose your preferred date and therapist to see available time slots</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-end mt-4 pt-3 border-top">
                                    <button type="button" id="Submit" class="btn btn-confirm btn-primary">
                                        <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                                    </button>
                                </div>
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

                // Step indicator management
                function updateStep(stepNumber) {
                    $('.step').removeClass('active');
                    for (let i = 1; i <= stepNumber; i++) {
                        $('#step-' + i).addClass('active');
                    }
                }

                $("#date").on('input', function() {
                    $("#staff").val('').change();
                    if ($(this).val()) {
                        updateStep(2);
                    }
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
                            '<p class="mb-2"><strong>Date:</strong> ' + formattedDate + '</p>' +
                            '<p class="mb-2"><strong>Client:</strong> ' + clientname + '</p>' +
                            '<p class="mb-2"><strong>Therapist:</strong> ' + staffname + '</p>' +
                            '<p class="mb-2"><strong>Service:</strong> ' + servicename + '</p>' +
                            '<p class="mb-2"><strong>Duration:</strong> ' + duration + '</p>' +
                            '<p class="mb-2"><strong>Time Slot:</strong> ' + formattedStartTime + ' - ' + formattedEndTime + '</p>' +
                            '<p class="mb-2"><strong>Amount:</strong> RM 1.00</p>' +
                            '<hr class="my-3">' +
                            '<p class="text-center text-muted small mb-0">Please review the booking details above before confirming.</p>' +
                            '</div>';

                        Swal.fire({
                            title: 'Confirm Booking Details',
                            html: bookingInfo,
                            showCancelButton: true,
                            confirmButtonText: 'Yes, Confirm Booking',
                            cancelButtonText: 'Cancel',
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
