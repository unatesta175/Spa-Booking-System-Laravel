<x-public.layout title="My Appointments">
    <div class="pb-9">
        <div class="container-small">
            <!-- Page Header -->
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">My Appointments</h2>
                    <p class="text-body-tertiary mb-0">Manage your spa appointments and bookings</p>
                </div>
                <div class="col-auto">
                    <a href="/service" class="btn btn-primary">
                        <span class="fas fa-plus me-2"></span>Book New Appointment
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-2">Total</h5>
                                    <h2 class="text-body-emphasis mb-0">{{ $appointments->count() }}</h2>
                                </div>
                                <div class="ps-3">
                                    <div class="echart-default-total-order" style="width:100px;height:60px" data-echart-responsive="true"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-2 text-warning">Pending</h5>
                                    <h2 class="text-warning-emphasis mb-0">{{ $appointments->where('bookingstat', 'Pending')->count() }}</h2>
                                </div>
                                <div class="ps-3">
                                    <div class="fs-7 text-warning"><i class="fas fa-clock fs-4"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-2 text-success">Confirmed</h5>
                                    <h2 class="text-success-emphasis mb-0">{{ $appointments->where('bookingstat', 'Confirmed')->count() }}</h2>
                                </div>
                                <div class="ps-3">
                                    <div class="fs-7 text-success"><i class="fas fa-check-circle fs-4"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card h-100 overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="mb-2 text-info">Paid</h5>
                                    <h2 class="text-info-emphasis mb-0">{{ $appointments->where('pay_stat', 'Paid')->count() }}</h2>
                                </div>
                                <div class="ps-3">
                                    <div class="fs-7 text-info"><i class="fas fa-dollar-sign fs-4"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointments Table -->
            <div id="appointmentTable"
                 data-list='{"valueNames":["appointment_id","date","service","therapist","amount","payment_status","booking_status"],"page":10,"pagination":true}'>
                <div class="row align-items-center justify-content-between g-3 mb-4">
                    <div class="col col-auto">
                        <div class="search-box">
                            <form class="position-relative" data-bs-toggle="search" data-bs-display="static">
                                <input class="form-control search-input search form-control-sm" type="search" placeholder="Search appointments" aria-label="Search" />
                                <span class="fas fa-search search-box-icon"></span>
                            </form>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-link text-body me-4 px-0" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="fas fa-file-export fs-9 me-2"></span>Export
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
                                <li><a class="dropdown-item" href="#" onclick="exportToExcel()"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                                <li><a class="dropdown-item" href="#" onclick="exportToPDF()"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                                <li><a class="dropdown-item" href="#" onclick="exportToCSV()"><i class="fas fa-file-csv me-2"></i>CSV</a></li>
                                <li><a class="dropdown-item" href="#" onclick="window.print()"><i class="fas fa-print me-2"></i>Print</a></li>
                            </ul>
                            <button class="btn btn-phoenix-secondary" type="button" data-list-filter="data-list-filter">
                                <span class="fas fa-filter" data-fa-transform="down-4"></span>
                                <span class="d-none d-sm-inline-block ms-1">Filter</span>
                            </button>
                            <button class="btn btn-phoenix-secondary" type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh">
                                <span class="fas fa-arrows-rotate" data-fa-transform="down-3" onclick="location.reload()"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mx-n4 mx-lg-n6 px-4 px-lg-6 mb-9 bg-body-emphasis border-y">
                    <div class="table-responsive scrollbar mx-n1 px-1">
                        <table class="table fs-9 mb-0 border-top border-translucent">
                            <thead>
                                <tr>
                                    <th class="white-space-nowrap fs-9 align-middle ps-0" style="max-width:20px; width:18px;">
                                        <div class="form-check mb-0 fs-8">
                                            <input class="form-check-input" id="checkbox-bulk-appointment-select" type="checkbox" data-bulk-select='{"body":"appointment-table-body"}' />
                                        </div>
                                    </th>
                                    <th class="sort white-space-nowrap align-middle" scope="col" style="width:15%; min-width:120px;" data-sort="appointment_id">APPOINTMENT ID</th>
                                    <th class="sort align-middle text-start" scope="col" data-sort="date" style="width:12%; min-width:100px;">DATE</th>
                                    <th class="sort align-middle text-start" scope="col" data-sort="service" style="width:15%;">SERVICE</th>
                                    <th class="sort align-middle text-start" scope="col" data-sort="therapist" style="width:12%;">THERAPIST</th>
                                    <th class="sort align-middle text-center" scope="col" style="width:10%;">TIME SLOT</th>
                                    <th class="sort align-middle text-end" scope="col" data-sort="amount" style="width:8%;">AMOUNT</th>
                                    <th class="sort align-middle text-center" scope="col" data-sort="payment_status" style="width:10%;">PAYMENT</th>
                                    <th class="sort align-middle text-center" scope="col" data-sort="booking_status" style="width:10%;">STATUS</th>
                                    <th class="sort align-middle text-end pe-0" scope="col" style="width:8%;">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="list" id="appointment-table-body">
                                @forelse ($appointments as $appointment)
                                <tr class="hover-actions-trigger btn-reveal-trigger position-static">
                                    <td class="fs-9 align-middle ps-0 py-3">
                                        <div class="form-check mb-0 fs-8">
                                            <input class="form-check-input" type="checkbox" data-bulk-select-row='{"appointment":"{{ $appointment->id }}"}' />
                                        </div>
                                    </td>
                                    <td class="appointment_id align-middle white-space-nowrap">
                                        <a class="fw-semibold text-body" href="#!">{{ $appointment->appointment_id }}</a>
                                    </td>
                                    <td class="date align-middle white-space-nowrap text-body-tertiary">
                                        {{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}
                                    </td>
                                    <td class="service align-middle white-space-nowrap">
                                        <a class="fw-semibold line-clamp-1" href="#!">{{ $appointment->service->name ?? 'N/A' }}</a>
                                    </td>
                                    <td class="therapist align-middle white-space-nowrap text-body">
                                        {{ $appointment->staff->name ?? 'N/A' }}
                                    </td>
                                    <td class="align-middle text-center white-space-nowrap text-body-tertiary fs-10">
                                        {{ $appointment->timeslot }}
                                    </td>
                                    <td class="amount align-middle text-end text-body-tertiary fw-semibold">
                                        RM {{ number_format($appointment->pay_amount, 2) }}
                                    </td>
                                    <td class="payment_status align-middle text-center fs-9 white-space-nowrap">
                                        @if ($appointment->pay_stat === 'Paid')
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-success">
                                                <span class="badge-label">Paid</span>
                                                <span class="ms-1" data-feather="check" style="height:12.8px;width:12.8px;"></span>
                                            </span>
                                        @else
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-warning">
                                                <span class="badge-label">Unpaid</span>
                                                <span class="ms-1" data-feather="alert-circle" style="height:12.8px;width:12.8px;"></span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="booking_status align-middle text-center fs-9 white-space-nowrap">
                                        @if ($appointment->bookingstat === 'Pending')
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-warning">
                                                <span class="badge-label">Pending</span>
                                            </span>
                                        @elseif ($appointment->bookingstat === 'Confirmed')
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-success">
                                                <span class="badge-label">Confirmed</span>
                                            </span>
                                        @elseif ($appointment->bookingstat === 'Cancelled')
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-danger">
                                                <span class="badge-label">Cancelled</span>
                                            </span>
                                        @else
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-secondary">
                                                <span class="badge-label">{{ $appointment->bookingstat }}</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle white-space-nowrap text-end pe-0">
                                        @if ($appointment->pay_stat !== 'Paid' && $appointment->bookingstat !== 'Cancelled')
                                            <div class="btn-reveal-trigger position-static">
                                                <button class="btn btn-sm dropdown-toggle dropdown-caret-none transition-none btn-reveal fs-10" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <span class="fas fa-ellipsis-h fs-10"></span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end py-2">
                                                    <a href="{{ route('appointment.pay', $appointment) }}" class="dropdown-item text-success confirmPay">
                                                        <span class="fas fa-credit-card me-2"></span>Pay Now
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="{{ route('appointment.cancel', $appointment) }}" method="POST" class="confirmCancel">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <span class="fas fa-times me-2"></span>Cancel Booking
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        @elseif ($appointment->pay_stat === 'Paid')
                                            <span class="badge badge-phoenix fs-10 badge-phoenix-success">
                                                <span class="fas fa-check-circle me-1"></span>Completed
                                            </span>
                                        @else
                                            <span class="text-body-tertiary fs-10">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center text-body-tertiary">
                                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                            <p class="mb-0">No appointments found</p>
                                            <a href="/service" class="btn btn-sm btn-primary mt-3">
                                                <span class="fas fa-plus me-2"></span>Book Your First Appointment
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row align-items-center justify-content-between py-2 pe-0 fs-9">
                        <div class="col-auto d-flex">
                            <p class="mb-0 d-none d-sm-block me-3 fw-semibold text-body" data-list-info="data-list-info"></p>
                            <a class="fw-semibold" href="#!" data-list-view="*">View all<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
                            <a class="fw-semibold d-none" href="#!" data-list-view="less">View Less<span class="fas fa-angle-right ms-1" data-fa-transform="down-1"></span></a>
                        </div>
                        <div class="col-auto d-flex">
                            <button class="page-link" data-list-pagination="prev"><span class="fas fa-chevron-left"></span></button>
                            <ul class="mb-0 pagination"></ul>
                            <button class="page-link pe-0" data-list-pagination="next"><span class="fas fa-chevron-right"></span></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('style')
    <style>
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    @endpush

    @push('script')
    <!-- DataTables Export Libraries -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <script>
        // Pay confirmation
        $(document).on('click', '.confirmPay', function(event) {
            event.preventDefault();
            const payUrl = $(this).attr('href');
            
            Swal.fire({
                title: 'Confirm Payment',
                text: 'Proceed to payment gateway?',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = payUrl;
                }
            });
        });

        // Export functions
        function exportToExcel() {
            const table = document.querySelector('#appointment-table-body');
            let csv = 'Appointment ID,Date,Service,Therapist,Time Slot,Amount,Payment Status,Booking Status\n';

            table.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 1) {
                    csv += `${cells[1].textContent.trim()},`;
                    csv += `${cells[2].textContent.trim()},`;
                    csv += `${cells[3].textContent.trim()},`;
                    csv += `${cells[4].textContent.trim()},`;
                    csv += `${cells[5].textContent.trim()},`;
                    csv += `${cells[6].textContent.trim()},`;
                    csv += `${cells[7].textContent.trim()},`;
                    csv += `${cells[8].textContent.trim()}\n`;
                }
            });

            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'appointments.csv';
            a.click();
        }

        function exportToCSV() {
            exportToExcel();
        }

        function exportToPDF() {
            window.print();
        }
    </script>
    @endpush
</x-public.layout>
