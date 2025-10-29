<x-admin.layout title="Create Category">


    <!-- left column -->
    <x-form.container name="Create Category Form">
        <!-- /.card-header -->
        <!-- form start -->
        <form method="POST" action="/admin/service-category/add" enctype="multipart/form-data" class="form-horizontal">
            @csrf
            <div class="card-body">

                            <x-form.input name="name" title="Name" type="text"  />
                            <x-form.input name="image" title="Image" type="file" />

 </div>
            <!-- /.card-body -->
            <div class="card-footer">
                <x-button.submit name="Submit" />
                <x-button.cancel name="Cancel" href="/admin/service-category/" float="float-right" />
            </div>
            <!-- /.card-footer -->
        </form>
    </x-form.container>


</x-admin.layout>
