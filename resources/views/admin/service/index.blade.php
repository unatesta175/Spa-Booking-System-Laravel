<x-admin.layout title="Service">




    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        {{-- Header --}}
                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                <div class="col-md-10 mt-1">
                                    <h3 class="mb-3">Service List</h3>
                                </div>
                                <div class="col-md-2 d-flex justify-content-end pb-2">
                                    <a href="/admin/service/add" role="button"
                                        class="btn btn-primary btn-block btn-sm w-auto "><i
                                            class="fa fa-folder-plus"></i>&nbsp;
                                        Create Service</a>
                                </div>
                            </div>
                        </div>
                        {{-- Header --}}

                        {{-- Content --}}
                        <div class="table-responsive scrollbar-overlay mx-n1 px-1">
                            <table id="table1" class=" table table-sm fs-9 mb-0 ">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Image</th>
                                        <th>Service</th>
                                        <th>Price</th>
                                        <th>Duration</th>
                                        <th>Type</th>
                                        <th>Category</th>
                                        {{-- <th>Details</th> --}}

                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($services as $key => $service)
                                        <tr>
                                            <td class="ps-2">{{ $key + 1 }}</td>
                                            <td class=" white-space-nowrap py-0">
                                                <div class="my-5 ">
                                                    <img src="{{ asset('storage/' . $service->image_01) }}"
                                                        class="img-fluid rounded-3 w-100" alt=""
                                                        style="max-width:100px;">
                                                </div>
                                            </td>
                                            <td>
                                                <h6 class=" text-body">{{ $service->name }}</h6>

                                            </td>
                                            <td>RM {{ round($service->price) }}</td>
                                            <td>{{ $service->formatted_duration }}</td>
                                            <td>{{ $service->type }}</td>
                                            <td>{{ $service->category->name }}</td>
                                            {{-- <td>{{ $service->details }}</td> --}}


                                            <td class="text-center">
                                                <form method="POST" action="/admin/service/{{ $service->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="btn-group">
                                                        <a href="/admin/service/edit/{{ $service->id }}" role="button"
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
                        {{-- Content --}}


                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->


</x-admin.layout>
