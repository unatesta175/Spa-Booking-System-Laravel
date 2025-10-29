@php
    use App\Models\User;
    // Assigning user's role to $path
$path = Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role);

// Determine user's image
    // $userImage = Auth::user()->image
    //     ? (Storage::exists('public/' . Auth::user()->image)
    //         ? asset('storage/' . Auth::user()->image)
    //         : (str_starts_with(Auth::user()->image, 'http')
    //             ? Auth::user()->image
    //             : asset('assets/img/team/man.png')))
    //     : asset('assets/img/team/man.png');

    $userImage = null;
    $isLocalImage = Auth::user()->image && Storage::exists('public/' . Auth::user()->image);
    $isExternalImage = Auth::user()->image && str_starts_with(Auth::user()->image, 'http');

@endphp


<nav class="navbar navbar-top fixed-top navbar-expand-lg" id="navbarCombo" data-navbar-top="combo"
    data-move-target="#navbarVerticalNav" style="display:none;">
    {{-- logo --}}
    <div class="navbar-logo">
        <button class="btn navbar-toggler navbar-toggler-humburger-icon hover-bg-transparent" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse"
            aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span
                    class="toggle-line"></span></span></button>
        <a class="navbar-brand me-1 me-sm-3" href="/{{ $path }}/dashboard">
            <div class="d-flex align-items-center">
                <img src="{{ asset('assets/img/KSB/big-logo.png') }}" alt="phoenix"
                    style="width: 90px; height: auto;" />

                {{-- <p class="logo-text ms-2 d-none d-sm-block">Lunara Spa</p> --}}
            </div>
    </div>
    </a>


    {{-- dropdown-panel --}}
    <div class="collapse navbar-collapse navbar-top-collapse justify-content-end" id="navbarTopCollapse">
        <ul class="navbar-nav navbar-nav-icons flex-row">

       

        <li class="nav-item dropdown"><a class="nav-link lh-1 pe-0" id="navbarDropdownUser" href="#!"
                role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                aria-expanded="false">
                <div class="avatar avatar-l ">
                    @if ($isLocalImage)
                        <img loading="lazy" src="{{ asset('storage/' . Auth::user()->image) }}"
                            class="rounded-circle" alt="">
                    @elseif ($isExternalImage)
                        <img loading="lazy" src="{{ Auth::user()->image }}" class="rounded-circle" alt="">
                    @else
                        <div class="avatar-name rounded-circle">
                            <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border"
                aria-labelledby="navbarDropdownUser">
                <div class="card position-relative border-0">
                    <div class="card-body p-0">
                        <div class="text-center pt-4 pb-3">
                            <div class="avatar avatar-xl">
                                @if ($isLocalImage)
                                    <img loading="lazy" src="{{ asset('storage/' . Auth::user()->image) }}"
                                        class="rounded-circle" alt="">
                                @elseif ($isExternalImage)
                                    <img loading="lazy" src="{{ Auth::user()->image }}" class="rounded-circle"
                                        alt="">
                                @else
                                    <div class="avatar-name rounded-circle">
                                        <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                    </div>
                                @endif
                            </div>
                            <h6 class="mt-2 text-body-emphasis">{{ ucwords(strtolower(Auth::user()->name)) }}</h6>
                            <h6 class="mt-2 text-body-quaternary">{{ Auth::user()->email }}</h6>
                        </div>

                    </div>
                    <div class="overflow-auto scrollbar" style="height: 5rem;">
                        <ul class="nav d-flex flex-column mb-2 pb-1">
                            <li class="nav-item"><a class="nav-link px-3" href="/{{ $path }}/profile"> <span
                                        class="me-2 text-body" data-feather="user"></span><span>Profile</span></a>
                            </li>
                            <li class="nav-item"><a class="nav-link px-3"
                                    href="/{{ $path }}/dashboard"><span class="me-2 text-body"
                                        data-feather="pie-chart"></span>Dashboard</a></li>

                        </ul>
                    </div>
                    <div class="card-footer p-0 border-top border-translucent">



                        <div class="px-3 my-2"> <a class="btn btn-phoenix-secondary d-flex flex-center w-100"
                                href="/{{ $path }}/logout"> <span class="me-2" data-feather="log-out">
                                </span>Log out</a></div>
                        <div class="my-2 text-center fw-bold fs-10 text-body-quaternary"></div>
                    </div>
                </div>
            </div>
        </li>
    </ul>
    </div>
</nav>
