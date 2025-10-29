<x-admin.layout title="Edit Category" value="{{ $category->name }}">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Category Details">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" enctype="multipart/form-data" action="/admin/service-category/edit/{{ $category->id }}" class="form-horizontal">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">

                            <x-form.input name="name" title="Name" type="text" value="{{ $category->name }}" />
                                <x-form.input name="image" title="Image" type="file" />
                            </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Save" />
                            <x-button.cancel name="Cancel" href="/admin/service-category" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout>
