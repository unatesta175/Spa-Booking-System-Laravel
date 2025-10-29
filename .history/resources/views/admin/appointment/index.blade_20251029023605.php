<x-admin.layout title="Appointments">

    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        {{-- Header --}}
                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                  <div class="col-md-12 mt-1">
                                      <h3 class="mb-3">{{ auth()->user()->role == 'Staff' ? 'My Appointments' : 'All Appointments' }}</h3>

                                      {{-- Success/Error Messages --}}
                                      @if(session('success'))
                                          <div class="alert alert-success alert-dismissible fade show" role="alert">
                                              <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                          </div>
                                      @endif

                                      @if(session('error'))
                                          <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                              <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                          </div>
                                      @endif

                                  </div>
                            </div>
                        </div>
                        {{-- Header --}}

                        {{-- Content --}}
                        <div class="table-responsive scrollbar-overlay mx-n1 px-1">
                            <table id="table1" class="table table-sm fs-9 mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Appointment ID</th>
                                        <th>Customer</th>
                                        <th>Staff</th>
                                        <th>Service</th>
                                        <th>Date</th>
                                        <th>Time Slot</th>
                                        <th>Duration</th>
                                        <th>Amount (RM)</th>
                                        <th>Payment Status</th>
                                        <th>Booking Status</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($appointments as $key => $appointment)
                                        <tr>
                                            <td class="ps-2">{{ $key + 1 }}</td>
                                            <td>
                                                <span class="fw-bold text-primary">{{ $appointment->appointment_id }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <h6 class="mb-0">{{ $appointment->user->name }}</h6>
                                                    <small class="text-muted">{{ $appointment->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>{{ $appointment->staff->name }}</td>
                                            <td>
                                                <div>
                                                    <h6 class="mb-0">{{ $appointment->service->name }}</h6>
                                                    <small class="text-muted">{{ $appointment->service->category->name }}</small>
                                                </div>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d M Y') }}</td>
                                            <td>{{ $appointment->timeslot }}</td>
                                            <td>{{ $appointment->duration }} min</td>
                                            <td>{{ number_format($appointment->pay_amount, 2) }}</td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        @if($appointment->pay_stat == 'Paid')
                                                            <span class="badge bg-success">Paid</span>
                                                        @else
                                                            <span class="badge bg-warning">Unpaid</span>
                                                        @endif
                                                    </div>

                                                    @if($appointment->pay_stat != 'Paid')
                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/process-payment" method="POST" class="ms-2">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-phoenix-primary" title="Process Payment">
                                                                <i class="fas fa-credit-card"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        @if($appointment->bookingstat == 'Confirmed')
                                                            <span class="badge bg-success">Confirmed</span>
                                                        @elseif($appointment->bookingstat == 'Pending')
                                                            <span class="badge bg-warning">Pending</span>
                                                        @elseif($appointment->bookingstat == 'Cancelled')
                                                            <span class="badge bg-danger">Cancelled</span>
                                                        @elseif($appointment->bookingstat == 'Completed')
                                                            <span class="badge bg-info">Completed</span>
                                                        @elseif($appointment->bookingstat == 'Check In')
                                                            <span class="badge bg-primary">Check In</span>
                                                        @elseif($appointment->bookingstat == 'Check Out')
                                                            <span class="badge bg-secondary">Check Out</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ $appointment->bookingstat }}</span>
                                                        @endif
                                                    </div>

                                                    @if($appointment->bookingstat != 'Cancelled' && $appointment->bookingstat != 'Completed')
                                                        <div class="btn-group ms-2">
                                                            <button type="button" class="btn btn-sm btn-phoenix-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                @if($appointment->bookingstat == 'Pending')
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Confirmed">
                                                                            <button type="submit" class="dropdown-item">
                                                                                <i class="fas fa-check-circle text-success me-2"></i>Confirm
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                    <li><hr class="dropdown-divider"></li>
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Cancelled">
                                                                            <button type="submit" class="dropdown-item text-danger">
                                                                                <i class="fas fa-times-circle me-2"></i>Cancel
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @elseif($appointment->bookingstat == 'Confirmed')
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Check In">
                                                                            <button type="submit" class="dropdown-item">
                                                                                <i class="fas fa-sign-in-alt text-primary me-2"></i>Check In
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                    <li><hr class="dropdown-divider"></li>
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Cancelled">
                                                                            <button type="submit" class="dropdown-item text-danger">
                                                                                <i class="fas fa-times-circle me-2"></i>Cancel
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @elseif($appointment->bookingstat == 'Check In')
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Check Out">
                                                                            <button type="submit" class="dropdown-item">
                                                                                <i class="fas fa-sign-out-alt text-secondary me-2"></i>Check Out
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @elseif($appointment->bookingstat == 'Check Out')
                                                                    <li>
                                                                        <form action="/{{ $path }}/appointments/{{ $appointment->id }}/status" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="bookingstat" value="Completed">
                                                                            <button type="submit" class="dropdown-item">
                                                                                <i class="fas fa-check-double text-info me-2"></i>Complete
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $appointment->created_at->format('d M Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                                    <p class="mb-0">No appointments found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Content --}}

                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->

</x-admin.layout>


