<x-public.layout title="Online Spa Booking">

    @push('style')
        <link href="{{ asset('vendors/slick-carousel/slick/slick.css') }}" rel="stylesheet" />
        <link href="{{ asset('vendors/slick-carousel/slick/slick-theme.css') }}" rel="stylesheet" />
        <link href="{{ asset('vendors/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />
    @endpush
    <!-- ============================================-->
    <!-- <section> begin ============================-->
    <section class="py-0">
        <div class="container-small">
            <div class="scrollbar px-3 pt-3">
                <div class="d-flex justify-content-between">
                    @foreach ($categories as $category)
                        <a class="icon-nav-item icon-nav-items" href="/category/{{ $category->id }}">
                            <div class="icon-container mb-2 rounded-circle">
                                <div class="my-5 d-flex justify-content-center align-items-center m-1">
                                    <img src="{{ asset('storage/' . $category->image) }}"
                                        class="img-fluid rounded-circle w-100" alt="" style="max-width:100px;">
                                </div>
                            </div>
                            <p class="nav-label">{{ $category->name }}</p>
                        </a>
                    @endforeach

                </div>
            </div>
        </div><!-- end of .container-->
    </section><!-- <section> close ============================-->
    <!-- ============================================-->



    {{-- hero-bg-1 --}}
    <section class="py-3">
        <div class="container px-0">
            <div class="hero-slider" style="position:relative;">
                <div
                    style="background: url({{ asset('assets/img/slider/11.png') }}) no-repeat; background-size: cover; border-radius: 0.5rem; background-position: center">
                    <div class="ps-lg-12 py-lg-16 col-xxl-5 col-lg-7 col-md-8 py-14 px-8 text-xs-center">
                        <p class="text-white fw-bold fs-1 mt-4 lh-1">Book a Slot <br>
                            Now!</p>
                        <p class="lead text-white ">There are variety of spa packages from all sorts of categories.</p>

                        <a href="/booking"class="btn btn-lg py-2 btn-outline-light rounded-pill mt-3 me-3 px-2 px-sm-4 fs-9 fs-sm-8"
                            style="background-color:"><span class="me-2 far fa-calendar"></span>Book Now</a>
                    </div>
                </div>
                <div
                    style="background: url({{ asset('assets/img/slider/10.png') }}) no-repeat; background-size: cover; border-radius: 0.5rem; background-position: center">
                    <div class="ps-lg-12 py-lg-16 col-xxl-5 col-lg-7 col-md-8 py-14 px-8 text-xs-center">
                        <p class="text-white fw-bold fs-1 lh-1 mt-4">
                            Give The Gift of Wellness
                        </p>
                        <p class="lead text-white">Search for the best massages from our spa to revitalize and heal your
                            body!
                        </p>
                        <a
                            href="/category"class="btn btn-lg py-2 btn-outline-light rounded-pill mt-3 me-3 px-2 px-sm-4 fs-9 fs-sm-8"><span
                                class="me-2 far fa-eye"></span>View Services</a>
                    </div>
                </div>
                <div
                    style="background: url({{ asset('assets/img/slider/9.png') }}) no-repeat; background-size: cover; border-radius: 0.5rem; background-position: center">
                    <div class="ps-lg-12 py-lg-16 col-xxl-5 col-lg-7 col-md-8 py-14 px-8 text-xs-center">
                        <h1 class="text-white fw-bold fs-1 lh-1 mt-4">Rejuvenate Your Senses</h1>
                        <p class="lead text-white">Indulge in a world of tranquility and wellness with our premium spa
                            products.
                            Let your skin glow</p>
                        <a
                            href="/book"class="btn btn-lg py-2 btn-outline-light rounded-pill mt-3 me-3 px-2 px-sm-4 fs-9 fs-sm-8"><span
                                class="me-2 far fa-eye"></span>View products</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- section category -->
    <section class="">
        <div class="container">
            <div class="row align-items-center mb-6">
                <div class="col-10">
                    <div>
                        <!-- heading    -->
                        <h3 class="align-items-center d-flex mb-0 h4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="feather feather-layers text-primary">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                            <span class="ms-3">Service by Categories</span>
                        </h3>
                    </div>
                </div>
                <div class="col-2">
                    <div class="slider-arrow slider-8-columns-arrow" id="slider-8-columns-arrows"></div>
                </div>
            </div>
            <div class="row g-6">
                <div class="col-12">
                    <div class="position-relative">
                        <div class="slider-8-columns" id="slider-8-columns">
                            <!-- item -->
                            @foreach ($categories as $category)
                                <div class="item" >

                                    <a href="category/{{ $category->id }}"
                                    class="text-decoration-none text-inherit">
                                    <!-- card -->
                                    <div class="card mb-3 card-lift rounded-5"
                                        style="margin-left:0.5rem; margin-right:0.5rem;">
                                        <div class="card-body text-center ">
                                            <div class="my-5 d-flex justify-content-center align-items-center">
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                    class="img-fluid rounded-4 " alt=""
                                                    style="width: 100%;
    height: auto;
    max-height: 150px;
    object-fit: cover; ">
                                            </div>
                                            <!-- text -->
                                            <div>
                                                <p class="fs-8 fw-semibold text-body-quaternary">
                                                    {{ $category->name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="py-0 px-xl-3">
        <div class="container px-xl-0 px-xxl-3">

            <div class="mb-6">
                <div class="d-flex flex-between-center mb-3">
                    <h3>Top Services</h3><a class="fw-bold d-none d-md-block" href="#!">Explore more<span
                            class="fas fa-chevron-right fs-9 ms-1"></span></a>
                </div>
                <div class="swiper-theme-container products-slider">
                    <div class="swiper swiper-container theme-slider"
                        data-swiper='{"slidesPerView":1,"spaceBetween":16,"breakpoints":{"450":{"slidesPerView":2,"spaceBetween":16},"576":{"slidesPerView":3,"spaceBetween":20},"768":{"slidesPerView":4,"spaceBetween":20},"992":{"slidesPerView":5,"spaceBetween":20},"1200":{"slidesPerView":6,"spaceBetween":16}}}'>
                        <div class="swiper-wrapper">
                            @foreach ($services as $service)
                                <div class="swiper-slide ">
                                    <div class="position-relative text-decoration-none product-card h-100 ">
                                        <div class="d-flex flex-column justify-content-between h-100 ">
                                            <div>
                                                <div
                                                    class=" rounded-4 border border-1 border-translucent rounded-3 position-relative mb-3 text-center p-3 img-wrapper">
                                                    <img class="img-fluid mx-auto d-block rounded-4"
                                                        src="{{ asset('storage/' . $service->image_01) }}"
                                                        alt="" />

                                                </div>
                                                <a class="stretched-link" href="appointment">
                                                    <span
                                                        class="badge badge-phoenix badge-phoenix-primary mb-2">{{ $service->category->name }}</span>
                                                    <h6 class=" lh-sm line-clamp-3 fs-8 product-name">
                                                        {{ $service->name }}</h6>
                                                </a>
                                            </div>
                                            <div>
                                                <h3 class="text-body-emphasis">RM {{ $service->price }}</h3>
                                                <p class="text-body-tertiary fw-semibold fs-9 lh-1 mb-0">
                                                    {{ $service->getFormattedDurationAttribute() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-nav">
                        <div class="swiper-button-next"><span class="fas fa-chevron-right nav-icon"></span></div>
                        <div class="swiper-button-prev"><span class="fas fa-chevron-left nav-icon"></span></div>
                    </div>
                </div><a class="fw-bold d-md-none" href="#!">Explore more<span
                        class="fas fa-chevron-right fs-9 ms-1"></span></a>
            </div>

        </div><!-- end of .container-->
    </section><!-- <section> close ============================-->
    <!-- ============================================-->

    @push('script')
        <script src="{{ asset('assets/js/slick-slider.js') }}"></script>
    @endpush


</x-public.layout>
