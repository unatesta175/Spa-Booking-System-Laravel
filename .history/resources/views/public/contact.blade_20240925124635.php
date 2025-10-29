@push('script')
    <script src='https://www.google.com/recaptcha/api.js'></script>
@endpush

<x-public.layout title="Contact Us">

    <section class="pt-2 pb-9">
        <div class="container-small">

            {{-- content --}}


            <!-- Header -->
            <nav class="mb-2" aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
            <div class="row align-items-center justify-content-between g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Contact Us</h2>
                </div>
            </div>
            <!-- end of header -->



            <div class="row g-5 g-lg-5">
                <div class="col-md-6 mb-5 mb-md-0 text-center text-md-start">
                    <h3 class="mb-3">Stay connected</h3>
                    <p class="mb-5">Stay connected with Kapas Spa Beauty's Help Center. Kapas Spa Beauty is available
                        for your
                        necessities at all times.</p>
                    <div class="d-flex flex-column align-items-center align-items-md-start gap-3 gap-md-0">
                        <div class="d-md-flex align-items-center">
                            <div class="icon-wrapper shadow-info"><span class="uil uil-phone text-primary fs-4 z-1 ms-2"
                                    data-bs-theme="light"></span></div>
                            <div class="flex-1 ms-3"><a class="link-900 fw-semibold text-body"
                                    href="tel:+60173788108">+60 17-378 8108</a>
                            </div>
                        </div>
                        <div class="d-md-flex align-items-center">
                            <div class="icon-wrapper shadow-info"><span
                                    class="uil uil-envelope text-primary fs-4 z-1 ms-2" data-bs-theme="light"></span>
                            </div>
                            <div class="flex-1 ms-3"><a class="fw-semibold text-body"
                                    href="mailto:kapasbeautyspa@email.com">kapasbeautyspa.com</a></div>
                        </div>
                        <div class="mb-6 d-md-flex align-items-center">
                            <div class="icon-wrapper shadow-info"><span
                                    class="uil uil-map-marker text-primary fs-4 z-1 ms-2" data-bs-theme="light"></span>
                            </div>
                            <div class="flex-1 ms-3"><a class="fw-semibold text-body"
                                    href="/https://g.page/KapasBeautySpa?share">A-1, 07, Jalan SS 6 / 5a, Dataran
                                    Glomac,<br> 47301 Petaling Jaya, Selangor</a></div>
                        </div>
                        <div class="d-flex">
                            <a href="https://www.facebook.com/KapasBeauty"><span
                                    class="fa-brands fa-facebook fs-6 text-primary me-3"></span></a>
                            <a href="https://www.instagram.com/kapasbeauty_spa/"><span
                                    class="fa-brands fa-instagram fs-6 text-primary me-3"></span></a>
                            <a href="https://www.youtube.com/channel/UCoWC4QYkX5Hzztsbep9uJ9Q"><span
                                    class="fa-brands fa-youtube fs-6 text-primary me-3"></span></a>
                            <a href="https://watsap.my/0173788108//Hi!_Kapas_Beauty_Spa."><span
                                    class="fa-brands fa-google fs-6 text-primary me-3"></span></a>
                            <a href="https://watsap.my/0173788108//Hi!_Kapas_Beauty_Spa."><span
                                    class="fa-brands fa-whatsapp fs-6 text-primary me-3"></span></a>
                            <a href="https://www.linkedin.com/in/kapas-beauty-spa-03b5bb52/"><span
                                    class="fa-brands fa-linkedin-in fs-6 text-primary"></span></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <h3 class="mb-3">Drop us a line</h3>
                    <p class="mb-7">If you have any query or suggestion , we are open to learn from you, Lets talk,
                        reach us anytime.</p>

                    <form action="/enquiry" method="POST" class="row g-4">
                        @csrf
                        <div class="col-12">
                            <input type="text" class="form-control bg-body-emphasis"placeholder="Nama" name="name" value="{{ old('name') }}" required/>
                        </div>
                        <div class="col-12">
                            <input type="email" class="form-control bg-body-emphasis"placeholder="Emel" name="email" value="{{ old('email') }}" required />
                        </div>
                        <div class="col-12">
                            <textarea class="form-control bg-body-emphasis" name="message" rows="3" required>{{ old('message') ?? 'Mesej' }}</textarea>
                        </div>
                        {{-- <div class="g-recaptcha col-12" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                        @if ($errors->has('g-recaptcha-response'))
                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                        @endif --}}
                        <div class="col-12 d-grid">
                            <button class="btn btn-outline-primary"
                                type="submit">Submit</button>
                        </div>
                        <div class="feedback"></div>
                    </form>
                </div>
            </div>


        </div>
    </section>
</x-public.layout>
