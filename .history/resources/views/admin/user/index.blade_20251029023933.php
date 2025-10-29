<x-admin.layout title="Customer">
    <!-- Main content -->

    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        {{-- Header --}}
                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                <div class="col-md-10 mt-1">
                                    <h3 class="mb-3">Customer List</h3>
                                </div>
                                <div class="col-md-2 mt-1 text-end">
                                    <a href="/admin/customer/create" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>Add Customer
                                    </a>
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
                        {{-- Header --}}

                        {{-- Content --}}
                        <div class="table-responsive scrollbar-overlay mx-n1 px-1">
                            <table id="table1" class=" table table-sm fs-9 mb-0 ">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Customer</th>

                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Provider</th>
                                        <th>Register Date</th>
                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    @foreach ($users as $key => $user)

                                    @php
                                    // Determine user's image or fallback
                                    $userImage = null;
                                    $isLocalImage = $user->image && Storage::exists('public/' . $user->image);
                                    $isExternalImage = $user->image && str_starts_with($user->image, 'http');


                                @endphp
                                        <tr>
                                            <td >{{ $key + 1 }}</td>

                                            <td class=" align-middle "><span class="d-flex align-items-center" >




                                                        @if ($isLocalImage)
                                                        <div class="avatar avatar-m"><img loading="lazy" src="{{ asset('storage/' . $user->image) }}" class="rounded-circle" alt=""></div>
                                                        @elseif ($isExternalImage)
                                                        <div class="avatar avatar-m"><img loading="lazy" src="{{ $user->image }}" class="rounded-circle" alt=""></div>
                                                        @else
                                                        <div class="avatar avatar-m">
                                                        <div class="avatar-name rounded-circle"><span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>  </div>
                                                        </div>
                                                        @endif



                                                <h6 class="mb-0 ms-3 text-body">{{ $user->name }}</h6>
                                              </td>




                                            <td ><a class="fw-semibold"
                                                    href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>
                                            <td >{{ $user->phone }}</td>
                                            <td >{{ $user->provider }}</td>
                                            <td >
                                                {{ Carbon\Carbon::parse($user->created_at)->toDateString() }}</td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/customer/edit/{{ $user->id }}"
                                                       class="btn btn-sm btn-phoenix-secondary"
                                                       title="Edit Customer">
                                                        <i class="fas fa-edit"></i>
                                                    </a>

                                                    <form action="/admin/customer/{{ $user->id }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-sm btn-phoenix-danger"
                                                                title="Delete Customer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>

                                                    <a href="/admin/customer/login/{{ $user->id }}"
                                                       class="btn btn-sm btn-phoenix-primary"
                                                       title="Login As User">
                                                        <i class="fas fa-sign-in-alt"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{-- Content --}}

                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->

    <!-- /.content -->
</x-admin.layout>
