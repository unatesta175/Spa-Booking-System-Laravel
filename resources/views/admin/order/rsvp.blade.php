<x-admin.layout title="RSVP">
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 mt-1">
                                    <h3 class="card-title">RSVP List - Order ID: {{ $order->order_id }}</h3>
                                </div>
                            </div>

                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="card card-body">
                                        <div class="lead">Total Attendance</div>
                                        <h1 class="mb-0">{{ $rsvps->where('status', 'Hadir')->sum('attendance_adult') + $rsvps->where('status', 'Hadir')->sum('attendance_child') }}{{ $order->event->guest_max > 0 ? '/'.$order->event->guest_max : '' }}</h1>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card card-body">
                                        <div class="lead">Total Absent</div>
                                        <h1 class="mb-0">{{ $rsvps->where('status', 'Tidak Hadir')->count() }}</h1>
                                    </div>
                                </div>          
                                <div class="col-md-3 mb-3">
                                    <div class="card card-body">
                                        <div class="lead">Total Attendance (Adult)</div>
                                        <h1 class="mb-0">{{ $rsvps->where('status', 'Hadir')->sum('attendance_adult') }}</h1>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="card card-body">
                                        <div class="lead">Total Attendance (Child)</div>
                                        <h1 class="mb-0">{{ $rsvps->where('status', 'Hadir')->sum('attendance_child') }}</h1>
                                    </div>
                                </div>                                                        
                            </div>
                            <table id="table1" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Total Adult</th>
                                        <th>Total Child</th>
                                        @if ($order->event->setting->rsvp_slot)
                                        <th>Time Slot</th>
                                        @endif
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rsvps as $item)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d') }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->contact }}</td>
                                            <td>{{ $item->status }}</td>
                                            <td>{{ $item->attendance_adult }}</td>
                                            <td>{{ $item->attendance_child }}</td>
                                            @if ($order->event->setting->rsvp_slot)
                                            <td>{{ $item->slot ? 'Slot ' . $item->slot : '' }}</td>
                                            @endif
                                            <td class="text-center">
                                                <form method="POST" action="/admin/order/rsvp/{{ $item->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-xs btn-default confirmDelete"
                                                        data-toggle="tooltip" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>                                        
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                        <!-- /.card-body -->
                    <div class="card-footer">
                        <x-button.back name="Back" href="/admin/order" />
                    </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</x-admin.layout>
