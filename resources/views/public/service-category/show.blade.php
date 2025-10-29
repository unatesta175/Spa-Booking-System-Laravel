<x-public.layout title="{{ $category->name }} - Category">
    <!-- Header -->
    <section class="pt-2 pb-9">
        <div class="container-small">
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/category">Category</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">{{ $category->name }}</h2>
                </div>

            </div>




            <div class="container py-6">
                <div class="row g-3">
                    @foreach ($services as $service)
                        <div class="col-12 col-sm-6 col-lg-4 d-flex">
                            <div class="card card-body rounded-5  flex-grow-1 text-center text-md-start" style="box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);">
                                <img src="{{ asset('storage/'.$service->image_01) }}" alt="{{ $service->name }}"
                                    class="img-fluid rounded-3 my-2" style="max-height: 500px; object-fit: cover;" loading="lazy">
                                <div class="name mt-3">
                                    <p class="fs-4 fw-bolder lh-1">{{ $service->name }}</p>
                                </div>
                                <div class="price text-muted fs-7 fw-bold text-primary">RM<span>{{ intval($service->price) }} Per Pax</span></div>
                                <div class="duration text-muted fs-7 fw-bold">Anggaran Masa: <span>{{ $service->getFormattedDurationAttribute() }}</span></div>
                                <div class="details mt-2 fs-8 text-body-quaternary ">
                                    <p>{{ $service->details }}</p>
                                </div>
                                {{-- <div class="extradetails mt-2">
                                    <p>{{ $service->extradetails }}</p>
                                </div> --}}
                                <div class="flex-btn mt-auto">
                                   <a href="/appointment/{{ $service->id }}"class="btn btn-lg btn-outline-primary rounded-pill w-100 me-3 px-2 px-sm-4 fs-9 fs-sm-8"><span class="me-2 far fa-calendar"></span>Book now</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>






        </div>




    </section>

</x-public.layout>
