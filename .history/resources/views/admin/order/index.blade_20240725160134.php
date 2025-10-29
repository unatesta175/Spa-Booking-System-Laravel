<x-admin.layout title="e-Card Orders">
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
                                @can('superadmin')
                                    <div class="col-md-2 d-flex justify-content-end">
                                        <a href="/admin/order/create" role="button"
                                            class="btn btn-primary btn-block btn-sm w-auto"><i class="fa fa-plus"></i>&nbsp;
                                            Create Order</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <input type="hidden" id="userRole" value="{{ Auth::user()->role }}">
                            <table id="orderTable" class="table table-bordered table-hover">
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
