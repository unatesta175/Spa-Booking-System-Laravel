<x-public.layout title="category">
    <!-- Header -->


    <section class="pt-2 pb-9">
        <div class="container-small">
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Category</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Category</h2>
                </div>

            </div>

            <div class="container">
                <div class="row g-3 g-xxl-0 h-100">
                    @foreach ($categories as $category)
                        <div class="col-12">
                            <div class="card rounded-5 align-items-center">

                                    <div class="card-body shadow">
                                        <div class="row dflex align-items-center text-center text-md-start">
                                            <div class="col-12 col-lg-6 col-sm-auto mb-1 d-flex justify-content-center align-items-center">
                                                <div class="avatar avatar-5xl" style="width: 100%; height: auto; max-width: 350px;">
                                                    <!-- Increased max-width to 350px for larger image size -->
                                                    <img class="rounded-4 img-fluid" src="{{ asset('storage/' . $category->image) }}" alt="" />
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 col-sm-auto flex-1">
                                                <p class="fs-3 fw-bolder">{{ $category->name }}</p>
                                                <p class="text-body-quaternary fs-8">{{ $category->description }}</p>

                                                @foreach ($category->tags as $tag)
                                                    <span class="badge badge-phoenix badge-phoenix-primary">{{ $tag->name }}</span>
                                                @endforeach
                                                <div class="flex-btn mt-9">
                                                    <a href="category/{{ $category->id }}"class="btn btn-lg btn-outline-primary rounded-pill w-100 me-3 px-2 px-sm-4 fs-9 fs-sm-8"><span class="me-2 far fa-eye"></span>View</a>
                                                 </div>
                                            </div>
                                        </div>
                                    </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


            {{-- <form action="" method="post" class="box fadeInUp">

                <div class="row">
                   <div class="image-container">
                      <div class="main-image">
                         <img src="images/sc1.png" alt="">
                      </div>

                   </div>
                   <div class="content">
                      <div class="name">Pakej Spa</div>

                      <div class="details">Serlahkan aura kewanitaan anda dengan pakej spa esklusif Kapas Beauty. Hilangkan
                         toksin dari badan, bersihkan kulit dan kembalikan kecantikan dalaman anda dengan pakej spa menyeluruh.
                      </div>

                      <div class="flex">
                         <div class="title">
                            SESUAI UNTUK
                         </div>
                      </div>
                      <div class="flex">
                         <ul>
                            <li>Bakal Pengantin</li>
                            <li>Ibu Lepas Bersalin</li>
                            <li>Golongan Berumur</li>
                            <li>Wanita Bekerjaya</li>
                            <li>Suri Rumah</li>

                         </ul>
                      </div>
                      <div class="flex-btn">
                      <a href="sv-pakej-spa.php" class="btn">Lihat Pakej Sedia Ada</a>

                      </div>
                   </div>
                </div>
             </form> --}}

        </div>




    </section>

</x-public.layout>
