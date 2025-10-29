<x-admin.layout title="Edit Tag" value="{{ $tag->name }}">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Tag Details">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/service-tag/edit/{{ $tag->id }}" class="form-horizontal">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" value="{{ $tag->name }}" />
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Save" />
                            <x-button.cancel name="Cancel" href="/admin/service-tag" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout>
