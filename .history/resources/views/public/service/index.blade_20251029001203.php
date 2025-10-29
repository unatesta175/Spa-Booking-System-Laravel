<x-public.layout title="Service">
    <!-- Header -->
    <section class="pt-2 pb-9">
        <div class="container-small">
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Service</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Our Services</h2>
                </div>
            </div>

            <!-- Services Grid -->
            <section class="pt-5 pb-9">
                <div class="row gx-3 gy-6 mb-8" id="serviceList">
                    @include('public.service.partials.services', ['services' => $services])
                </div>
            </section>

        </div>
    </section>

</x-public.layout>
