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
                        <div id="revenueChart" style="height: 300px; width: 100%;"></div>
                    </div>
                </div>
            </div>

            {{-- Appointments by Status --}}
            <div class="col-12 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h4 class="mb-3">Appointment Status</h4>
                        <div id="statusChart" style="height: 300px; width: 100%;"></div>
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
                        <div id="dailyChart" style="height: 250px; width: 100%;"></div>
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

    {{-- ECharts Scripts with Phoenix Theme Styling --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const { getColor } = window.phoenix.utils;

            // Helper function to get theme colors
            const getThemeColor = (name) => {
                const colorMap = {
                    'primary': getColor('primary'),
                    'success': getColor('success'),
                    'info': getColor('info'),
                    'warning': getColor('warning'),
                    'danger': getColor('danger'),
                    'secondary': getColor('secondary-color'),
                    'bodyBg': getColor('body-highlight-bg'),
                    'borderColor': getColor('border-color'),
                    'textEmphasis': getColor('light-text-emphasis')
                };
                return colorMap[name] || name;
            };

            // Revenue Chart (Line Chart)
            const revenueChart = echarts.init(document.getElementById('revenueChart'));
            const revenueOption = {
                color: [getThemeColor('primary')],
                tooltip: {
                    trigger: 'axis',
                    padding: [7, 10],
                    backgroundColor: getThemeColor('bodyBg'),
                    borderColor: getThemeColor('borderColor'),
                    textStyle: { color: getThemeColor('textEmphasis') },
                    borderWidth: 1,
                    formatter: function(params) {
                        return `<strong>${params[0].name}</strong><br/>RM ${parseFloat(params[0].value).toFixed(2)}`;
                    }
                },
                xAxis: {
                    type: 'category',
                    data: {!! json_encode(array_column($monthlyRevenue, 'month')) !!},
                    axisLabel: {
                        color: getThemeColor('secondary'),
                        fontFamily: 'Nunito Sans',
                        fontWeight: 600,
                        fontSize: 12.8
                    },
                    axisLine: {
                        lineStyle: { color: getThemeColor('borderColor') }
                    },
                    axisTick: { show: false }
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        color: getThemeColor('secondary'),
                        fontFamily: 'Nunito Sans',
                        fontWeight: 600,
                        fontSize: 12.8,
                        formatter: 'RM {value}'
                    },
                    splitLine: {
                        lineStyle: { color: getThemeColor('borderColor'), type: 'dashed' }
                    }
                },
                series: [{
                    name: 'Revenue',
                    type: 'line',
                    data: {!! json_encode(array_column($monthlyRevenue, 'revenue')) !!},
                    smooth: true,
                    lineStyle: { width: 3 },
                    showSymbol: true,
                    symbol: 'circle',
                    symbolSize: 8,
                    areaStyle: {
                        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                            offset: 0,
                            color: 'rgba(11, 94, 215, 0.3)'
                        }, {
                            offset: 1,
                            color: 'rgba(11, 94, 215, 0.05)'
                        }])
                    }
                }],
                grid: { left: '3%', right: '4%', bottom: '3%', top: '3%', containLabel: true }
            };
            revenueChart.setOption(revenueOption);

            // Status Doughnut Chart
            const statusChart = echarts.init(document.getElementById('statusChart'));
            const statusOption = {
                color: [getThemeColor('success'), getThemeColor('primary'), getThemeColor('warning'), getThemeColor('danger')],
                tooltip: {
                    trigger: 'item',
                    padding: [7, 10],
                    backgroundColor: getThemeColor('bodyBg'),
                    borderColor: getThemeColor('borderColor'),
                    textStyle: { color: getThemeColor('textEmphasis') },
                    borderWidth: 1,
                    formatter: '{b}: {c} ({d}%)'
                },
                series: [{
                    type: 'pie',
                    radius: ['50%', '80%'],
                    avoidLabelOverlap: false,
                    itemStyle: {
                        borderRadius: 10,
                        borderColor: '#fff',
                        borderWidth: 2
                    },
                    label: { show: false },
                    emphasis: {
                        label: {
                            show: true,
                            fontSize: 16,
                            fontWeight: 'bold',
                            fontFamily: 'Nunito Sans'
                        }
                    },
                    data: [
                        { value: {{ $completedAppointments }}, name: 'Completed' },
                        { value: {{ $confirmedAppointments }}, name: 'Confirmed' },
                        { value: {{ $pendingAppointments }}, name: 'Pending' },
                        { value: {{ $cancelledAppointments }}, name: 'Cancelled' }
                    ]
                }]
            };
            statusChart.setOption(statusOption);

            // Daily Appointments Bar Chart
            const dailyChart = echarts.init(document.getElementById('dailyChart'));
            const dailyOption = {
                color: [getThemeColor('primary')],
                tooltip: {
                    trigger: 'axis',
                    padding: [7, 10],
                    backgroundColor: getThemeColor('bodyBg'),
                    borderColor: getThemeColor('borderColor'),
                    textStyle: { color: getThemeColor('textEmphasis') },
                    borderWidth: 1,
                    axisPointer: { type: 'shadow' },
                    formatter: '{b}: {c} appointments'
                },
                xAxis: {
                    type: 'category',
                    data: {!! json_encode(array_column($dailyAppointments, 'date')) !!},
                    axisLabel: {
                        color: getThemeColor('secondary'),
                        fontFamily: 'Nunito Sans',
                        fontWeight: 600,
                        fontSize: 12.8
                    },
                    axisLine: {
                        lineStyle: { color: getThemeColor('borderColor') }
                    },
                    axisTick: { show: false }
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        color: getThemeColor('secondary'),
                        fontFamily: 'Nunito Sans',
                        fontWeight: 600,
                        fontSize: 12.8
                    },
                    splitLine: {
                        lineStyle: { color: getThemeColor('borderColor'), type: 'dashed' }
                    }
                },
                series: [{
                    type: 'bar',
                    data: {!! json_encode(array_column($dailyAppointments, 'count')) !!},
                    barWidth: '60%',
                    itemStyle: {
                        borderRadius: [4, 4, 0, 0]
                    }
                }],
                grid: { left: '3%', right: '4%', bottom: '3%', top: '3%', containLabel: true }
            };
            dailyChart.setOption(dailyOption);

            // Responsive resize
            window.addEventListener('resize', function() {
                revenueChart.resize();
                statusChart.resize();
                dailyChart.resize();
            });

            // Theme change support
            document.body.addEventListener('clickControl', ({ detail: { control } }) => {
                if (control === 'phoenixTheme') {
                    setTimeout(() => {
                        revenueChart.dispose();
                        statusChart.dispose();
                        dailyChart.dispose();

                        echarts.init(document.getElementById('revenueChart')).setOption(revenueOption);
                        echarts.init(document.getElementById('statusChart')).setOption(statusOption);
                        echarts.init(document.getElementById('dailyChart')).setOption(dailyOption);
                    }, 100);
                }
            });
        });
    </script>

</x-admin.layout>
