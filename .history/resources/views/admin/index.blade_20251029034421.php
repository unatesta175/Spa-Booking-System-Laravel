<x-admin.layout title="Dashboard">

    <div class="pb-5">
        {{-- Stats Cards --}}
        <div class="row g-4 mb-4">
            {{-- Total Appointments --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                                <span class="fa-solid fa-square fa-stack-2x text-primary-light"></span>
                                <span class="fa-solid fa-calendar fa-stack-1x text-primary"></span>
                            </span>
                            <div class="ms-3 flex-1">
                                <h4 class="mb-0">{{ $totalAppointments }}</h4>
                                <p class="text-body-secondary fs-9 mb-0">Total Appointments</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-success-subtle text-success">Completed: {{ $completedAppointments }}</span>
                            <span class="badge bg-warning-subtle text-warning">Pending: {{ $pendingAppointments }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Revenue --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                                <span class="fa-solid fa-square fa-stack-2x text-success-light"></span>
                                <span class="fa-solid fa-dollar-sign fa-stack-1x text-success"></span>
                            </span>
                            <div class="ms-3 flex-1">
                                <h4 class="mb-0">RM {{ number_format($totalRevenue, 2) }}</h4>
                                <p class="text-body-secondary fs-9 mb-0">Total Revenue</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-success-subtle text-success">Paid: {{ $paidAppointments }}</span>
                            <span class="badge bg-danger-subtle text-danger">Unpaid: {{ $unpaidAppointments }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Today's Appointments --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                                <span class="fa-solid fa-square fa-stack-2x text-info-light"></span>
                                <span class="fa-solid fa-clock fa-stack-1x text-info"></span>
                            </span>
                            <div class="ms-3 flex-1">
                                <h4 class="mb-0">{{ $todayAppointments }}</h4>
                                <p class="text-body-secondary fs-9 mb-0">Today's Appointments</p>
                            </div>
                        </div>
                        <p class="text-body-tertiary fs-10 mb-0">This Month: {{ $monthAppointments }}</p>
                    </div>
                </div>
            </div>

            {{-- Customers / Pending Payments --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                                <span class="fa-solid fa-square fa-stack-2x text-warning-light"></span>
                                <span class="fa-solid fa-{{ $isStaff ? 'money-bill' : 'users' }} fa-stack-1x text-warning"></span>
                            </span>
                            <div class="ms-3 flex-1">
                                @if($isStaff)
                                    <h4 class="mb-0">RM {{ number_format($pendingPayments, 2) }}</h4>
                                    <p class="text-body-secondary fs-9 mb-0">Pending Payments</p>
                                @else
                                    <h4 class="mb-0">{{ $totalCustomers }}</h4>
                                    <p class="text-body-secondary fs-9 mb-0">Total Customers</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="row g-4 mb-4">
            {{-- Monthly Revenue Chart --}}
            <div class="col-12 col-xl-8">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <h4 class="mb-1">Revenue Trend</h4>
                                <p class="text-body-tertiary mb-0">Last 6 months revenue overview</p>
                            </div>
                        </div>
                        <canvas id="revenueChart" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- Appointments by Status --}}
            <div class="col-12 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-3">Appointment Status</h4>
                        <canvas id="statusChart" style="height: 300px;"></canvas>
                        <div class="mt-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bullet-item bg-success me-2"></div>
                                    <span class="text-body fs-9">Completed</span>
                                </div>
                                <span class="fw-semibold">{{ $completedAppointments }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bullet-item bg-primary me-2"></div>
                                    <span class="text-body fs-9">Confirmed</span>
                                </div>
                                <span class="fw-semibold">{{ $confirmedAppointments }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bullet-item bg-warning me-2"></div>
                                    <span class="text-body fs-9">Pending</span>
                                </div>
                                <span class="fw-semibold">{{ $pendingAppointments }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="bullet-item bg-danger me-2"></div>
                                    <span class="text-body fs-9">Cancelled</span>
                                </div>
                                <span class="fw-semibold">{{ $cancelledAppointments }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daily Appointments & Top Services Row --}}
        <div class="row g-4 mb-4">
            {{-- Daily Appointments (Last 7 days) --}}
            <div class="col-12 col-xl-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-3">Weekly Appointments</h4>
                        <canvas id="dailyChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- Top Services --}}
            <div class="col-12 col-xl-6">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-3">Top Services</h4>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th class="text-center">Bookings</th>
                                        <th class="text-end">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topServices as $service)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $service->name }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-phoenix badge-phoenix-primary">{{ $service->booking_count ?? 0 }}</span>
                                        </td>
                                        <td class="text-end">
                                            <span class="text-success fw-semibold">RM {{ number_format($service->total_revenue ?? 0, 2) }}</span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-body-tertiary">No data available</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Appointments --}}
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <h4 class="mb-1">Recent Appointments</h4>
                                <p class="text-body-tertiary mb-0">Latest booking activities</p>
                            </div>
                            <a href="/{{ $isStaff ? 'staff' : 'admin' }}/appointments" class="btn btn-sm btn-phoenix-primary">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm fs-9 mb-0">
                                <thead>
                                    <tr>
                                        <th>Appointment ID</th>
                                        <th>Customer</th>
                                        <th>Service</th>
                                        @if(!$isStaff)
                                        <th>Staff</th>
                                        @endif
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                        <th>Payment</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentAppointments as $appointment)
                                    <tr>
                                        <td><span class="fw-semibold">{{ $appointment->appointment_id }}</span></td>
                                        <td>{{ $appointment->user->name ?? 'N/A' }}</td>
                                        <td>{{ $appointment->service->name ?? 'N/A' }}</td>
                                        @if(!$isStaff)
                                        <td>{{ $appointment->staff->name ?? 'N/A' }}</td>
                                        @endif
                                        <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($appointment->starttime)->format('h:i A') }}</td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'Pending' => 'warning',
                                                    'Confirmed' => 'primary',
                                                    'Check In' => 'info',
                                                    'Check Out' => 'info',
                                                    'Completed' => 'success',
                                                    'Cancelled' => 'danger'
                                                ];
                                                $color = $statusColors[$appointment->bookingstat] ?? 'secondary';
                                            @endphp
                                            <span class="badge badge-phoenix badge-phoenix-{{ $color }}">{{ $appointment->bookingstat }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-phoenix badge-phoenix-{{ $appointment->pay_stat == 'Paid' ? 'success' : 'danger' }}">
                                                {{ $appointment->pay_stat }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-semibold">RM {{ number_format($appointment->pay_amount, 2) }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ $isStaff ? 7 : 8 }}" class="text-center text-body-tertiary py-4">
                                            <i class="fas fa-calendar-times fa-3x mb-3 d-block text-body-tertiary"></i>
                                            No appointments found
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyRevenue, 'month')) !!},
                datasets: [{
                    label: 'Revenue (RM)',
                    data: {!! json_encode(array_column($monthlyRevenue, 'revenue')) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'RM ' + value.toFixed(2);
                            }
                        }
                    }
                }
            }
        });

        // Status Pie Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Confirmed', 'Pending', 'Cancelled'],
                datasets: [{
                    data: [{{ $completedAppointments }}, {{ $confirmedAppointments }}, {{ $pendingAppointments }}, {{ $cancelledAppointments }}],
                    backgroundColor: [
                        'rgb(25, 135, 84)',
                        'rgb(13, 110, 253)',
                        'rgb(255, 193, 7)',
                        'rgb(220, 53, 69)'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Daily Appointments Chart
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_column($dailyAppointments, 'date')) !!},
                datasets: [{
                    label: 'Appointments',
                    data: {!! json_encode(array_column($dailyAppointments, 'count')) !!},
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderColor: 'rgb(13, 110, 253)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

</x-admin.layout>
