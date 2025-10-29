<x-admin.layout title="Change Password">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="New Password">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/{{ $path }}/profile/password" class="form-horizontal">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <x-form.input name="password" title="New Password" type="password" />
                            <x-form.input name="password_confirmation" title="Confirm Password" type="password" />
                        </div>
                        <!-- /.card-body -->
                        <div class="border-top border-dashed pt-4">
                            <x-button.submit name="Save"/>
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout>
