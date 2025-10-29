<x-public.layout title="Profil">
    <!-- Header -->
    <section class="pt-5 pb-9">
        <div class="container-small">
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Profile</h2>
                </div>
                <div class="col-auto">
                    <div class="row g-2 g-sm-3">
                        <div class="col-auto"><button class="btn btn-phoenix-danger"><span
                                    class="fas fa-trash-alt me-2"></span>Delete customer</button></div>
                        <div class="col-auto"><button class="btn btn-phoenix-secondary"><span
                                    class="fas fa-key me-2"></span>Reset password</button></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-12 mb-6">
                <div class="card h-200">
                    <div class="card-body">
                        <div class="border-bottom border-dashed">
                            <h4 class="mb-3">Edit Profile<button class="btn btn-link p-0" type="button"> <span
                                        class="fas fa-edit fs-9 ms-3 text-body-quaternary"></span></button></h4>
                        </div>
                        <div class="pt-4 mb-4 mb-lg-2 mb-xl-2">

                            <form method="POST" action="/profile">
                                @csrf
                                @method('PATCH')
                                <div class="row g-3 mb-5">
                                    <x-form.input4spa title="Nama" name="name" type="text"
                                        value="{!! $user->name !!}" attribute="maxlength=200" />
                                    <x-form.input4spa title="Emel" name="email" type="email"
                                        value="{!! $user->email !!}" attribute="maxlength=200" />
                                    <x-form.input4spa title="No Telefon" name="phone" type="tel"
                                        value="{!! $user->phone !!}" attribute="maxlength=20" />
                                </div>
                                <div class="text-end"><button class="btn btn-primary px-7">Save changes</button></div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>


            <div>




    </section>
</x-public.layout>
