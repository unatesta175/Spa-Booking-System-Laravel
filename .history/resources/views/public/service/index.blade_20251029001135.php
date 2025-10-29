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
                    <h2 class="mb-0">Service</h2>
                </div>

            </div>




            <section class="pt-5 pb-9">
                <div class="product-filter-container">
                    <div class="row">
                        <div class="col-12">
                            <div class="product-filter-offcanvas bg-body scrollbar phoenix-offcanvas phoenix-offcanvas-fixed"
                                id="productFilterColumn">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="mb-0">Filters</h3><button class="btn d-lg-none p-0"
                                        data-phoenix-dismiss="offcanvas"><span
                                            class="uil uil-times fs-8"></span></button>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseAvailability" role="button" aria-expanded="true"
                                    aria-controls="collapseAvailability">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Availability</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseAvailability">
                                    <div class="mb-2 p-2">
                                        <select class="form-select form-select-sm" id="categoryFilter">
                                            <option value="all">All Categories</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseColorFamily" role="button" aria-expanded="true"
                                    aria-controls="collapseColorFamily">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Color family</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseColorFamily">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckBlack" type="checkbox" name="color" checked><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckBlack">Black</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckBlue" type="checkbox" name="color"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckBlue">Blue</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckRed" type="checkbox" name="color"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckRed">Red</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseBrands" role="button" aria-expanded="true"
                                    aria-controls="collapseBrands">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Brands</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseBrands">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckBlackberry" type="checkbox" name="brands"
                                                checked><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckBlackberry">Blackberry
                                            </label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckApple" type="checkbox" name="brands"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckApple">Apple
                                            </label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckNokia" type="checkbox" name="brands"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckNokia">Nokia
                                            </label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckSony" type="checkbox" name="brands"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flexCheckSony">Sony
                                            </label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flexCheckLG" type="checkbox" name="brands"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body mb-0 fw-normal"
                                                for="flexCheckLG">LG
                                            </label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapsePriceRange" role="button" aria-expanded="true"
                                    aria-controls="collapsePriceRange">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Price range</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapsePriceRange">
                                    <div class="d-flex justify-content-between mb-3">
                                        <div class="input-group me-2"><input class="form-control" type="text"
                                                aria-label="First name" placeholder="Min"><input class="form-control"
                                                type="text" aria-label="Last name" placeholder="Max"></div><button
                                            class="btn btn-phoenix-primary px-3" type="button">Go</button>
                                    </div>
                                </div><a class="btn px-0 y-4 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseRating" role="button" aria-expanded="true"
                                    aria-controls="collapseRating">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Rating</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseRating">
                                    <div class="d-flex align-items-center mb-1"><input class="form-check-input me-3"
                                            id="flexRadio1" type="radio" name="flexRadio"><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span></div>
                                    <div class="d-flex align-items-center mb-1"><input class="form-check-input me-3"
                                            id="flexRadio2" type="radio" name="flexRadio"><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span>
                                        <p class="ms-1 mb-0">&amp; above</p>
                                    </div>
                                    <div class="d-flex align-items-center mb-1"><input class="form-check-input me-3"
                                            id="flexRadio3" type="radio" name="flexRadio"><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span>
                                        <p class="ms-1 mb-0">&amp; above </p>
                                    </div>
                                    <div class="d-flex align-items-center mb-1"><input class="form-check-input me-3"
                                            id="flexRadio4" type="radio" name="flexRadio"><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span>
                                        <p class="ms-1 mb-0">&amp; above</p>
                                    </div>
                                    <div class="d-flex align-items-center mb-3"><input class="form-check-input me-3"
                                            id="flexRadio5" type="radio" name="flexRadio"><span
                                            class="fa fa-star text-warning fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span><span
                                            class="fa-regular fa-star text-warning-light fs-9 me-1"></span>
                                        <p class="ms-1 mb-0">&amp; above </p>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseDisplayType" role="button" aria-expanded="true"
                                    aria-controls="collapseDisplayType">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Display type</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseDisplayType">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="lcdInput" type="checkbox" name="displayType" checked><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="lcdInput">LCD</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="ipsInput" type="checkbox" name="displayType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="ipsInput">IPS</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="oledInput" type="checkbox" name="displayType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="oledInput">OLED</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="amoledInput" type="checkbox" name="displayType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="amoledInput">AMOLED</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="retinaInput" type="checkbox" name="displayType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="retinaInput">Retina</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseCondition" role="button" aria-expanded="true"
                                    aria-controls="collapseCondition">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Condition</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseCondition">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="newInput" type="checkbox" name="condition" checked><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="newInput">New</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="usedInput" type="checkbox" name="condition"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="usedInput">Used</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="refurbrishedInput" type="checkbox" name="condition"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="refurbrishedInput">Refurbrished</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseDelivery" role="button" aria-expanded="true"
                                    aria-controls="collapseDelivery">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Delivery</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseDelivery">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="freeShippingInput" type="checkbox" name="delivery" checked><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="freeShippingInput">Free Shipping</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="oneDayShippingInput" type="checkbox" name="delivery"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="oneDayShippingInput">One-day Shipping</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="codInput" type="checkbox" name="delivery"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="codInput">Cash on Delivery</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseCampaign" role="button" aria-expanded="true"
                                    aria-controls="collapseCampaign">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Campaign</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseCampaign">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="summerSaleInput" type="checkbox" name="campaign"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="summerSaleInput">Summer Sale</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="marchMadnessInput" type="checkbox" name="campaign"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="marchMadnessInput">March Madness</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="flashSaleInput" type="checkbox" name="campaign"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="flashSaleInput">Flash Sale</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="bogoBlastInput" type="checkbox" name="campaign"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="bogoBlastInput">BOGO Blast</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseWarranty" role="button" aria-expanded="true"
                                    aria-controls="collapseWarranty">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Warranty</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseWarranty">
                                    <div class="mb-2">
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="threeMonthInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="threeMonthInput">3 months</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="sixMonthInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="sixMonthInput">6 months</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="oneYearInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="oneYearInput">1 year</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="twoYearsInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="twoYearsInput">2 years</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="threeYearsInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="threeYearsInput">3 years</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="fiveYearsInput" type="checkbox" name="warranty"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="fiveYearsInput">5 years</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseWarrantyType" role="button" aria-expanded="true"
                                    aria-controls="collapseWarrantyType">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Warranty Type</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseWarrantyType">
                                    <div class="mb-2">
                                        <div class="form-check mb-0x"><input class="form-check-input mt-0"
                                                id="replacementInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="replacementInput">Replacement</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="serviceInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="serviceInput">Service</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="partialCoveregeInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="partialCoveregeInput">Partial Coverage</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="appleCareInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="appleCareInput">Apple Care</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="moneyBackInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="moneyBackInput">Money back</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="extendableInput" type="checkbox" name="warrantyType"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="extendableInput">Extendable</label></div>
                                    </div>
                                </div><a class="btn px-0 d-block collapse-indicator" data-bs-toggle="collapse"
                                    href="#collapseCertification" role="button" aria-expanded="true"
                                    aria-controls="collapseCertification">
                                    <div class="d-flex align-items-center justify-content-between w-100">
                                        <div class="fs-8 text-body-highlight">Certification</div><span
                                            class="fa-solid fa-angle-down toggle-icon text-body-quaternary"></span>
                                    </div>
                                </a>
                                <div class="collapse show" id="collapseCertification">
                                    <div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="rohsInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="rohsInput">RoHS</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="fccInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="fccInput">FCC</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="conflictInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="conflictInput">Conflict Free</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="isoOneInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="isoOneInput">ISO 9001:2015</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="isoTwoInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="isoTwoInput">ISO 27001:2013</label></div>
                                        <div class="form-check mb-0"><input class="form-check-input mt-0"
                                                id="isoThreeInput" type="checkbox" name="certification"><label
                                                class="form-check-label d-block lh-sm fs-8 text-body fw-normal mb-0"
                                                for="isoThreeInput">IEC 61000-4-2</label></div>
                                    </div>
                                </div>
                            </div>
                            <div class="phoenix-offcanvas-backdrop d-lg-none" data-phoenix-backdrop></div>
                        </div>
                        <div class="col-lg-9 col-xxl-10">
                            <div class="row gx-3 gy-6 mb-8" id="serviceList">

                                @include('public.service.partials.services', ['services' => $services])

                            </div>

                        </div>
                    </div>
                </div><!-- end of .container-->
            </section>

        </div>

    </section>

    @push('script')
    <script>
        var publicserviceindex = "{{ route('public.service.index') }}";
    </script>
    <script src="{{ asset('assets/js/service-filter.js') }}"></script>
    @endpush

</x-public.layout>
