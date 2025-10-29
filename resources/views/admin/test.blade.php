<x-admin.layout title="Profile" value="{{ $user->name }}">
    <!-- Main content -->


    <x-form.container name="Profile Details">
        <table class="table table-borderless mt-4">
            <tbody>


                <x-form.row-view title="Name" value="{{ $user->name }}" />
                <x-form.row-view title="Email" value="{{ $user->email }}" />
                <x-form.row-view title="Phone Number" value="{{ $user->phone }}" />
                <x-form.row-view title="Role" value="{{ $user->role }}" />
            </tbody>
        </table>


        <div class="border-top border-dashed pt-4">
            <x-button.password name="Change Password" href="/{{ $path }}/profile/password" />
        </div>


    </x-form.container>




    <!-- /.content -->
</x-admin.layout>
