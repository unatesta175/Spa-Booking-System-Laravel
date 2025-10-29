<x-admin.layout title="Create Tag">


    <!-- left column -->
    <x-form.container name="Create Tag Form">
        <!-- /.card-header -->
        <!-- form start -->
        <form method="POST" action="/admin/service-tag/add" class="form-horizontal">
            @csrf
            <div class="card-body">

                            <x-form.input name="name" title="Name" type="text"  />

 </div>
            <!-- /.card-body -->
            <div class="card-footer">
                <x-button.submit name="Submit" />
                <x-button.cancel name="Cancel" href="/admin/service-tag/" float="float-right" />
            </div>
            <!-- /.card-footer -->
        </form>
    </x-form.container>


</x-admin.layout>
