<x-admin.layout title="Edit Staff" value="{{ $staff->name }}">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Staff Details">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/staff/edit/{{ $staff->id }}" class="form-horizontal" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" value="{{ $staff->name }}" />
                            <x-form.input name="email" title="Email" type="email" value="{{ $staff->email }}" attribute="readonly" />
                            <x-form.input name="phone" title="Phone Number" type="tel" value="{{ $staff->phone }}" />
                            <x-form.input name="referral" title="Referral Code" type="text" value="{{ $staff->referral->code }}" />
                            <x-form.input name="bank_name" title="Bank Name" type="text" value="{{ $staff->bank->bank_name }}" />
                            <x-form.input name="account" title="Account No" type="text" value="{{ $staff->bank->account }}" />
                            <x-form.input name="image" title="Profile Image" type="file" value="{{ $staff->image }}"/>
                            </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Save" />
                            <x-button.cancel name="Cancel" href="/admin/staff" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout>
