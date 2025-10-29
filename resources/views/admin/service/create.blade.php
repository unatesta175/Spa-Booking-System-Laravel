<x-admin.layout title="Create Service">

    <!-- left column -->
    <x-form.container name="Create Service">
        <!-- /.card-header -->

        <!-- form start -->
        <form method="POST" action="/admin/service/add" enctype="multipart/form-data" class="form-horizontal">
            @csrf
            <div class="row g-3">
                <x-form.input4spa name="name" title="Name" type="text" />
                <x-form.input4spa name="price" title="Price (RM)" type="text"
                    placeholder="e.g., 50.00, 100.00, 250.50" />
                <x-form.input4spa name="duration" title="Duration (Minutes)" type="text"
                    placeholder="e.g., 30, 60, 180" />
                <x-form.select4spa name="category_id" title="Category" type="text" />
                <x-form.input4spa name="details" title="Details" type="textarea" />
                <x-form.input4spa name="extradetails" title="Extra Details" type="textarea" />
                <x-form.select4spa name="type" title="Type" type="text" />
                <x-form.input4spa name="image_01" title="Image 1" type="file" />
                {{-- <x-form.input4spa name="image_02" title="Image 2" type="file" />
                <x-form.input4spa name="image_03" title="Image 3" type="file" /> --}}



                <div class="text-end">
                    <x-button.submit name="Submit" />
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
