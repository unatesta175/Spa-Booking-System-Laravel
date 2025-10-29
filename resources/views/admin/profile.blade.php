<x-admin.layout title="Profile" value="{{ $user->name }}">
    <!-- Main content -->

    <x-form.container name="Profile Details">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tbody>

                    <x-form.row-view title="Name" value="{{ $user->name }}" />
                    <x-form.row-view title="Email" value="{{ $user->email }}" />
                    <x-form.row-view title="Phone Number" value="{{ $user->phone }}" />
                    <x-form.row-view title="Role" value="{{ $user->role }}" />

                </tbody>
            </table>
        </div>
        <div class="border-top border-dashed pt-4">
            <div class="d-flex gap-2">
                <a href="/{{ $path }}/profile/edit" class="btn btn-primary">
                    <span class="fas fa-edit me-2"></span>Edit Profile
                </a>
                <x-button.password name="Change Password" href="/{{ $path }}/profile/password" />
            </div>
        </div>

    </x-form.container>

    <!-- /.content -->
</x-admin.layout>
