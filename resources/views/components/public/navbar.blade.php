<!-- ============================================-->
<!-- <section> begin ============================-->
<section class="py-0 sticky-navbar">
    <div class="container-small">
        <div class="ecommerce-topbar">
            <nav class="navbar navbar-expand-lg navbar-light px-0">
                <div class="row gx-0 gy-2 w-100 flex-between-center">
                    <div class="col-auto"><a class="text-decoration-none" href="/">
                            <div class="d-flex align-items-center"><img src="{{ asset('assets/img/KSB/big-logo.png') }}"
                                    alt="phoenix" width="100" />

                            </div>
                        </a></div>
                    <div class="col-auto order-md-1">
                        <ul class="navbar-nav navbar-nav-icons flex-row me-n2">

                            {{-- profile --}}
                            @auth

                                @php
                                    // Determine user's image
// $userImage = Auth::user()->image
//     ? (Storage::exists('public/' . Auth::user()->image)
//         ? asset('storage/' . Auth::user()->image)
//         : (str_starts_with(Auth::user()->image, 'http')
//             ? Auth::user()->image
//             : asset('assets/img/team/man.png'))
//     )
//     : asset('assets/img/team/man.png');

$userImage = null;
$isLocalImage =
    Auth::user()->image && Storage::exists('public/' . Auth::user()->image);
$isExternalImage =
    Auth::user()->image && str_starts_with(Auth::user()->image, 'http');
                                @endphp
                                {{-- @php
dd($userImage); // This will dump the variable and halt the execution
@endphp --}}

                                <li class="nav-item dropdown"><a class="nav-link px-2" id="navbarDropdownUser"
                                        href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                                        aria-haspopup="true" aria-expanded="false"><span class="text-body-tertiary"
                                            data-feather="user" style="height:20px;width:20px;"></span></a>
                                    <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border mt-2"
                                        aria-labelledby="navbarDropdownUser">
                                        <div class="card position-relative border-0">
                                            <div class="card-body p-0">
                                                <div class="text-center pt-4 pb-3">
                                                    <div class="avatar avatar-xl ">
                                                        @if ($isLocalImage)
                                                            <img loading="lazy"
                                                                src="{{ asset('storage/' . Auth::user()->image) }}"
                                                                class="rounded-circle" alt="">
                                                        @elseif ($isExternalImage)
                                                            <img loading="lazy" src="{{ Auth::user()->image }}"
                                                                class="rounded-circle" alt="">
                                                        @else
                                                            <div class="avatar-name rounded-circle">
                                                                <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                                            </div>
                                                        @endif

                                                    </div>
                                                    <h6 class="mt-2 text-body-emphasis">
                                                        {{ ucwords(strtolower(Auth::user()->name)) }}</h6>
                                                    <h6 class="mt-2 fs-9 text-body-quaternary">{{ Auth::user()->email }}
                                                    </h6>
                                                </div>

                                            </div>
                                            <div class="overflow-auto scrollbar" style="height: 8rem;">
                                                <ul class="nav d-flex flex-column mb-2 pb-1">
                                                    <li class="nav-item"><a class="nav-link px-3" href="/profile">
                                                            <span class="me-2 text-body"
                                                                data-feather="user"></span><span>Profile</span></a>
                                                    </li>
                                                    <li class="nav-item"><a class="nav-link px-3" href="/appointment">
                                                            <span class="me-2 text-body"
                                                                data-feather="calendar"></span>My Appointments</a></li>


                                            </div>
                                            <div class="card-footer p-0 border-top border-translucent">


                                                <div class="px-3 pt-3">
                                                    <form action="/logout" method="POST" id="logout-form">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-phoenix-secondary d-flex flex-center w-100">
                                                            <span class="me-2" data-feather="log-out"></span>Log
                                                            out
                                                        </button>
                                                    </form>


                                                <div class="my-2 text-center fw-bold fs-10 text-body-quaternary"><a
                                                        class="text-body-quaternary me-1" href="#!">Privacy
                                                        policy</a>&bull;<a class="text-body-quaternary mx-1"
                                                        href="#!">Terms</a>&bull;<a class="text-body-quaternary ms-1"
                                                        href="#!">Cookies</a></div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endauth

                            @guest
                                <a href="/login "class="btn btn-outline-primary rounded-pill me-2 ms-3"
                                    type="button">Login / Sign up</a>
                            @endguest
                            {{-- profile --}}
                        </ul>

                    </div>
                    <div class="col-12 col-md-6">
                        <div class="search-box ecommerce-search-box w-100">
                            <form class="position-relative" data-bs-toggle="search" data-bs-display="static"><input
                                    class="form-control search-input search form-control-sm" type="search"
                                    placeholder="Search" aria-label="Search" />
                                <span class="fas fa-search search-box-icon"></span>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div><!-- end of .container-->
</section><!-- <section> close ============================-->
<!-- ============================================-->

<nav class="ecommerce-navbar navbar-expand navbar-light bg-body justify-content-between">
    <div class="container-small d-flex flex-between-center" data-navbar="data-navbar">
        <div class="dropdown"><button class="btn text-body ps-0 pe-5 text-nowrap dropdown-toggle dropdown-caret-none"
                data-category-btn="data-category-btn" data-bs-toggle="dropdown"><span
                    class="fas fa-bars me-2"></span>Category</button>
            <div class="dropdown-menu border border-translucent py-0 category-dropdown-menu">
                <div class="card border-0 scrollbar" style="max-height: 657px;">
                    <div class="card-body p-6 pb-3">

                        <div class="text-center border-top border-translucent pt-3"><a class="fw-bold"
                                href="#!">See all Categories<span class="fas fa-angle-right ms-1"
                                    data-fa-transform="down-1"></span></a></div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="navbar-nav justify-content-end align-items-center">
            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link ps-0 active"
                    href="/">Home</a></li>
            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link" href="/category">Categories</a>
            </li>
            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link" href="/service">Services</a></li>
            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link pe-0" href="/contact-us">Contact Us</a></li>

            @auth

            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link"
                    href="/appointment">My appointments</a></li>

            <li class="nav-item" data-nav-item="data-nav-item"><a class="nav-link pe-0" href="/profile">Profile</a></li>
            <li class="nav-item dropdown" data-nav-item="data-nav-item" data-more-item="data-more-item"><a
                    class="nav-link dropdown-toggle dropdown-caret-none fw-bold pe-0" href="javascript: void(0)"
                    id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                    data-boundary="window" data-bs-reference="parent"> More<span
                        class="fas fa-angle-down ms-2"></span></a>
                <div class="dropdown-menu dropdown-menu-end category-list" aria-labelledby="navbarDropdown"
                    data-category-list="data-category-list"></div>
            </li>
            @endauth
        </ul>
    </div>
</nav>
<div class="ecommerce-homepage pt-5 mb-9">
