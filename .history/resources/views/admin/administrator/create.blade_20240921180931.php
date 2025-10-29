<x-admin.layout title="Register Admin">
 

                <!-- left column -->
                <x-form.container name="Admin Registration Form">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/administrator/register" class="form-horizontal">
                        @csrf
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" />
                            <x-form.input name="email" title="Email" type="email" />
                            <x-form.input name="phone" title="Phone Number" type="tel" />
                            <x-form.select name="role" title="Role" />
                            <x-form.input name="password" title="Password" type="password" />
                            <x-form.input name="password_confirmation" title="Confirm Password" type="password" />
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Submit" />
                            <x-button.cancel name="Cancel" href="/admin/administrator" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>


</x-admin.layout>
