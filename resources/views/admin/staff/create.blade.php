<x-admin.layout title="Register Staff">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Staff Registration Form">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/staff/register" class="form-horizontal" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" />
                            <x-form.input name="email" title="Email" type="email" />
                            <x-form.input name="phone" title="Phone Number" type="tel" />
                            <x-form.input name="password" title="Password" type="password" />
                            <x-form.input name="password_confirmation" title="Confirm Password" type="password" />
                            <x-form.input name="referral" title="Referral Code" type="text" />
                            <x-form.input name="bank_name" title="Bank Name" type="text" />
                            <x-form.input name="account" title="Account No" type="text" />
                            <x-form.input name="image" title="Profile Image" type="file" />

                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Submit" />
                            <x-button.cancel name="Cancel" href="/admin/staff" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout>
