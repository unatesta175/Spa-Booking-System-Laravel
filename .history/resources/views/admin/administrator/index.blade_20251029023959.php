<x-admin.layout title="Administrator">




    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        {{-- Header --}}
                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                <div class="col-md-10 mt-1">
                                    <h3 class="mb-3">Administrators & Staff</h3>
                                </div>
                                <div class="col-md-2 d-flex justify-content-end pb-2">
                                    <a href="/admin/administrator/register" role="button"
                                        class="btn btn-primary btn-block btn-sm w-auto "><i
                                            class="fa fa-plus"></i>&nbsp;
                                        Add Admin/Staff</a>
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
                                        <th>Admin</th>

                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Role</th>
                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($admins as $key => $admin)
                                        @php
                                            // Determine user's image
$adminImage = null;
$isLocalImage = $admin->image && Storage::exists('public/' . $admin->image);
$isExternalImage = $admin->image && str_starts_with($admin->image, 'http');

                                        @endphp
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td "><span class="d-flex align-items-center" >
                                             @if ($isLocalImage)
                                                <div class="avatar avatar-m"><img loading="lazy"
                                                        src="{{ asset('storage/' . $admin->image) }}"
                                                        class="rounded-circle" alt=""></div>
                                            @elseif ($isExternalImage)
                                                <div class="avatar avatar-m"><img loading="lazy"
                                                        src="{{ $admin->image }}" class="rounded-circle" alt="">
                                                </div>
                                            @else
                                                <div class="avatar avatar-m">
                                                    <div class="avatar-name rounded-circle">
                                                        <span>{{ strtoupper(substr($admin->name, 0, 1)) }}</span> </div>
                                                </div>
                                    @endif
                                    <h6 class="mb-0 ms-3 text-body">{{ $admin->name }}</h6>
                                    </span>
                                    </td>
                                    <td>{{ $admin->email }}</td>
                                    <td>{{ $admin->phone }}</td>
                                    <td>
                                        @if($admin->role == 'Admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif($admin->role == 'Staff')
                                            <span class="badge bg-info">Staff</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $admin->role }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="/admin/administrator/edit/{{ $admin->id }}"
                                               class="btn btn-sm btn-phoenix-secondary"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form method="POST" action="/admin/administrator/{{ $admin->id }}" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-phoenix-danger"
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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


</x-admin.layout>

