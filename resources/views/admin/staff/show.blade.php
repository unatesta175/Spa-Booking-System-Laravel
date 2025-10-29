<x-admin.layout title="Vendor Orders">
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 mt-1">
                                    <h3 class="card-title">Order List</h3>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table1" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Customer Name</th>
                                        <th>Contact</th>
                                        <th>Event Date</th>
                                        <th>Price</th>
                                        <th>Referral</th>
                                        <th>Status</th>
                                        <th>Link</th>
                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>{{ $order->order_id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d') }}</td>
                                            <td>{{ $order->user->name }}</td>
                                            <td>{{ $order->contact }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order->event->date)->format('Y-m-d') }}</td>
                                            <td>RM{{ $order->price }}</td>
                                            <td>{{ isset($order->referral->code) ? $order->referral->code : '' }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ $order->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $order->status ? 'Paid' : 'Unpaid' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="/{{ $order->event->slug }}" target="_blank">
                                                    <span class="badge bg-info">
                                                        <i class="fa fa-play"></i> Digital Card
                                                    </span>
                                                </a>
                                                &nbsp;
                                                <span class="badge bg-warning">
                                                    <i class="fa fa-eye" data-toggle="tooltip" title="Viewers"></i>
                                                    {{ $order->event->viewer }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <form method="POST" action="/admin/order/{{ $order->event_id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-xs btn-default"
                                                            data-toggle="dropdown" aria-expanded="false">
                                                            <i class="fas fa-clipboard"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-right" style="">
                                                            <li>
                                                                <a class="dropdown-item" onclick="copyOrderInfo('{{ $order->id }}')" href="javascript:void(0)">
                                                                    Copy Order Info
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" onclick="copySalesOrder('{{ $order->id }}')" href="javascript:void(0)">
                                                                    Copy Sales Order
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" onclick="copyInvitation('{{ $order->id }}')" href="javascript:void(0)">
                                                                    Copy Invitation
                                                                </a>
                                                            </li>
                                                        </ul>
                                                        <a href="/admin/order/rsvp/{{ $order->order_id }}"
                                                            role="button" class="btn btn-xs btn-default"
                                                            data-toggle="tooltip" title="RSVP">
                                                            <i class="fas fa-book"></i>
                                                        </a>
                                                        <a href="/admin/order/guestbook/{{ $order->order_id }}"
                                                            role="button" class="btn btn-xs btn-default"
                                                            data-toggle="tooltip" title="Guestbook">
                                                            <i class="fas fa-address-book"></i>
                                                        </a>
                                                        <a href="/admin/order/edit/{{ $order->order_id }}"
                                                            role="button" class="btn btn-xs btn-default"
                                                            data-toggle="tooltip" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="submit"
                                                            class="btn btn-xs btn-default confirmDelete"
                                                            data-toggle="tooltip" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</x-admin.layout>
