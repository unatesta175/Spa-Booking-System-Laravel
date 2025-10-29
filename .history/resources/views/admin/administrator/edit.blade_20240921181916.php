<x-admin.layout title="Edit Admin" value="{{ $admin->name }}">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Admin Details">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/administrator/edit/{{ $admin->id }}" class="form-horizontal">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" value="{{ $admin->name }}" />
                            <x-form.input name="email" title="Email" type="email" value="{{ $admin->email }}" />
                            <x-form.input name="phone" title="Phone Number" type="tel" value="{{ $admin->phone }}" />
                            <x-form.select name="role" title="Role" value="{{ $admin->role }}" />
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Save" />
                            <x-button.cancel name="Cancel" href="/admin/administrator" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>
          
    <!-- /.content -->
</x-admin.layout>
