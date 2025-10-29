

<x-public.layout title="{{ $service }} - Service">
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
                    <h2 class="mb-0">Service</h2>
                </div>

            </div>

            <div class="col-12 col-lg-12 mb-6">
                <div class="card h-200">
                    <div class="card-body">



                      <p>{{ $service->name }}</p>

                    </div>
                </div>
            </div>
        </div>




    </section>

</x-public.layout>
