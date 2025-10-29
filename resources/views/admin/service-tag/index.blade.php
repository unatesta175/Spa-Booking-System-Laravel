<x-admin.layout title="Tag">




    <div class="container-fluid mb-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        {{-- Header --}}
                        <div class="border-bottom border-dashed mb-3">
                            <div class="row ">
                                <div class="col-md-10 mt-1">
                                    <h3 class="mb-3">Tag List</h3>
                                </div>
                                <div class="col-md-2 d-flex justify-content-end pb-2">
                                    <a href="/admin/service-tag/add" role="button"
                                        class="btn btn-primary btn-block btn-sm w-auto "><i
                                            class="fa fa-folder-plus"></i>&nbsp;
                                        Create Tag</a>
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
                                        <th>Tag</th>


                                        <th style="width: 5%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tags as $key => $tag)

                                        <tr>
                                            <td class="ps-2">{{ $key + 1 }}</td>
                                            <td >
                                    <h6 class=" text-body">{{ $tag->name }}</h6>

                                    </td>


                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="/admin/service-tag/edit/{{ $tag->id }}"
                                               class="btn btn-sm btn-phoenix-secondary"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form method="POST" action="/admin/service-tag/{{ $tag->id }}" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this tag?');">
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
