<x-admin.layout title="Staff">
    <!-- Main content -->
    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">



                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                <div class="col-md-10 mt-1">
                                    <h3 class="mb-3">Staff List</h3>
                                </div>
                                <div class="col-md-2 d-flex justify-content-end pb-2">
                                    <a href="/admin/staff/register" role="button"
                                        class="btn btn-primary btn-block btn-sm w-auto "><i
                                            class="fa fa-plus"></i>&nbsp;
                                        Add Staff</a>
                                </div>
                            </div>

                            {{-- Success/Error Messages --}}
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <div class="table-responsive scrollbar-overlay mx-n1 px-1">
                            <table id="table1" class=" table table-sm fs-9 mb-0 ">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Staff</th>

                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Banking Info</th>
                                        <th>Referral Code</th>

                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($staffs as $key => $staff)




                                    @php
                                            // Determine user's image
$staffImage = null;
$isLocalImage = $staff->image && Storage::exists('public/' . $staff->image);
$isExternalImage = $staff->image && str_starts_with($staff->image, 'http');

                                @endphp

                                        <tr>
                                            <td >{{ $key + 1 }}</td>
                                            <td "><span class="d-flex align-items-center" >
                                                @if ($isLocalImage)
                                                   <div class="avatar avatar-m"><img loading="lazy"
                                                           src="{{ asset('storage/' . $staff->image) }}"
                                                           class="rounded-circle" alt=""></div>
                                               @elseif ($isExternalImage)
                                                   <div class="avatar avatar-m"><img loading="lazy"
                                                           src="{{ $staff->image }}" class="rounded-circle" alt="">
                                                   </div>
                                               @else
                                                   <div class="avatar avatar-m">
                                                       <div class="avatar-name rounded-circle">
                                                           <span>{{ strtoupper(substr($staff->name, 0, 1)) }}</span> </div>
                                                   </div>
                                       @endif
                                       <h6 class="mb-0 ms-3 text-body">{{ $staff->name }}</h6>
                                       </span>
                                       </td>

                                            <td ><a class="fw-semibold"
                                                href="mailto:{{ $staff->email }}">{{ $staff->email }}</a></td>
                                            <td >{{ $staff->phone }}</td>
                                            <td >{{ $staff->bank->bank_name}} - {{ $staff->bank->account }}</td>
                                            <td >{{ $staff->referral->code }}</td>


                                            <td class="text-center">
                                                <form method="POST" action="/admin/staff/{{ $staff->id }}" >
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="btn-group">
                                                        <a href="/admin/staff/view/{{ $staff->id }}" role="button"
                                                            class="btn btn-xs btn-default" data-toggle="tooltip"
                                                            title="View Order">
                                                            <i class="fas fa-bars"></i>
                                                        </a>
                                                        <a href="/admin/staff/edit/{{ $staff->id }}" role="button"
                                                            class="btn btn-xs btn-default" data-toggle="tooltip"
                                                            title="Edit">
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

