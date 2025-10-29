{{-- <x-admin.layout title="Edit Service" value="{{ $service->name }}">
    <!-- Main content -->

                <!-- left column -->
                <x-form.container name="Service Details">
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="POST" action="/admin/service/edit/{{ $service->id }}" class="form-horizontal">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <x-form.input name="name" title="Name" type="text" value="{{ $service->name }}" />
                            <x-form.input name="price" title="Price (RM)" type="text" value="{{ round($service->price) }}" />
                            <x-form.input name="duration" title="Duration (Minutes)" type="text" value="{{ $service->duration }}" />
                            <x-form.input name="category_id" title="Category" type="text" value="{{ $service->category->name }}" />
                            <x-form.input name="type" title="Type" type="text" value="{{ $service->type }}" />
                            <x-form.input name="details" title="Details" type="text" value="{{ $service->details }}" />
                            <x-form.input name="extradetails" title="Extra Details" type="text" value="{{ $service->extradetails }}" />

                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <x-button.submit name="Save" />
                            <x-button.cancel name="Cancel" href="/admin/service" float="float-right" />
                        </div>
                        <!-- /.card-footer -->
                    </form>
                </x-form.container>

    <!-- /.content -->
</x-admin.layout> --}}
@php
    // Determine user's image
// $userImage = Storage::exists('public/' . Auth::user()->image)
//     ? asset('storage/' . Auth::user()->image)
//     : (str_starts_with(Auth::user()->image, 'http')
//         ? Auth::user()->image
//         : asset('assets/img/team/man.png'));

$userImage = null;
$isLocalImage = $service->image_01 && Storage::exists('public/' . $service->image_01);


@endphp

<x-admin.layout title="Edit Service" value="{{ $service->name }}">


    <!-- left column -->
    <x-form.container name="Edit Service">
        <!-- /.card-header -->
        <div class="col-12 col-sm-auto">
            <input class="d-none" id="avatarFile" type="file" />
            <label class="cursor-pointer avatar avatar-4xl m-3" for="avatarFile">
                @if ($isLocalImage)
                    <img loading="lazy" src="{{ asset('storage/' . $service->image_01) }}"
                        class="rounded-circle" alt="">
                @endif
            </label>
        </div>
        <!-- form start -->
        <form method="POST" action="/admin/service/edit/{{ $service->id }}" enctype="multipart/form-data"
            class="form-horizontal">
            @csrf
            @method('PATCH')
            <div class="row g-3">
                <x-form.input4spa name="name" title="Name" type="text" value="{{ $service->name }}" />
                <x-form.input4spa name="price" title="Price (RM)" type="text"
                    placeholder="e.g., 50.00, 100.00, 250.50" value="{{ $service->price }}" />
                <x-form.input4spa name="duration" title="Duration (Minutes)" type="text"
                    placeholder="e.g., 30, 60, 180" value="{{ $service->duration }}" />
                <x-form.select4spa name="category_id" title="Category" type="text"
                    value="{{ $service->category->name }}" />
                <x-form.input4spa name="details" title="Details" type="textarea" value="{{ $service->details }}" />
                <x-form.input4spa name="extradetails" title="Extra Details" type="textarea"
                    value="{!! $service->extradetails !!}" />
                <x-form.select4spa name="type" title="Type" type="text" value="{{ $service->type }}" />
                <x-form.input4spa name="image_01" title="Image 1" type="file" value="{{ $service->image_01 }}" />
                {{-- <x-form.input4spa name="image_02" title="Image 2" type="file" value="{{ $service->image_02 }}" />
                <x-form.input4spa name="image_03" title="Image 3" type="file" value="{{ $service->image_03 }}" /> --}}






                <div class="text-end">
                    <x-button.submit name="Save" />
                    <x-button.cancel name="Cancel" href="/admin/service" float="float-right" />
                </div>
            </div>
        </form>

    </x-form.container>

    @push('script')
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

        <!-- Initialize CKEditor -->
        <script>
            ClassicEditor
                .create(document.querySelector('#extradetails'))
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush

</x-admin.layout>
