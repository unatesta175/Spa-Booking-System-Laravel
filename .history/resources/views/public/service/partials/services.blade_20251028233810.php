@foreach ($services as $service)
    <div class="col-12 col-sm-6 col-md-4 col-xxl-2">
        <div class="product-card-container h-100">
            <div class="position-relative text-decoration-none product-card h-100">
                <div class="d-flex flex-column justify-content-between h-100">
                    <div>
                        <div
                            class=" rounded-4 border border-1 border-translucent rounded-3 position-relative mb-3 text-center p-3 img-wrapper">
                            <img class="img-fluid mx-auto d-block rounded-4"
                                src="{{ asset('storage/' . $service->image_01) }}" alt="" />

                        </div><a class="stretched-link" href="/service/{{ $service->id }}">
                            <span
                                class="badge badge-phoenix badge-phoenix-primary mb-2">{{ $service->category->name }}</span>
                            <h5 class="mb-2 lh-sm line-clamp-3 fs-6 product-name">
                                {{ $service->name }}</h5>
                        </a>

                    </div>
                    <div>
                        <p class="fs-8 text-body-tertiary mb-2">{{ $service->getFormattedDurationAttribute() }}
                        </p>


                        <h3 class="text-body-emphasis mb-0">RM
                            {{ $service->price }} per pax</h3>


                    </div>

                </div>
            </div>
        </div>

    </div>
@endforeach

<div class="d-flex justify-content-end ">
    <nav aria-label="Page navigation example ">
        {{ $services->links() }}
    </nav>
</div>
