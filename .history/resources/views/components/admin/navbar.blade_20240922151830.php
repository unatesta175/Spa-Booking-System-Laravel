@php
    use App\Models\User;
    // Assigning user's role to $path
$path = Auth::user()->role == 'Staff' || Auth::user()->role == 'Manager' ? 'staff' : strtolower(Auth::user()->role);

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

                {{-- <p class="logo-text ms-2 d-none d-sm-block">Kapas Spa Beauty</p> --}}
            </div>
    </div>
    </a>
    </div>

    {{-- dropdown-panel --}}
    <div class="collapse navbar-collapse navbar-top-collapse order-1 order-lg-0 justify-content-center"
        id="navbarTopCollapse">
        <ul class="navbar-nav navbar-nav-top" data-dropdown-on-hover="data-dropdown-on-hover">
            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-chart-pie"></span>Home</a>
                <ul class="dropdown-menu navbar-dropdown-caret">
                    <li><a class="dropdown-item" href="index.html">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="shopping-cart"></span>Dashboard</div>
                        </a></li>
                    <li><a class="dropdown-item" href="dashboard/project-management.html">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="clipboard"></span>Profile</div>
                        </a></li>
                    <li><a class="dropdown-item" href="dashboard/crm.html">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="phone"></span>Calendar Bookings</div>
                        </a></li>

                </ul>
            </li>
            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-cube"></span>Shop</a>
                <ul class="dropdown-menu navbar-dropdown-caret">


                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="calendar"></span>Bookings</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="shopping-cart"></span>Orders</div>
                        </a></li>
                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <div class="dropdown-item-wrapper"><span
                                    class="uil fs-8 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span
                                        class="me-2 uil" data-feather="tag"></span>Services</span></div>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ asset('apps/email/inbox.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>List</div>
                                </a></li>
                            <li><a class="dropdown-item" href="{{ asset('apps/email/email-detail.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Categories</div>
                                </a></li>

                        </ul>
                    </li>
                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <div class="dropdown-item-wrapper"><span
                                    class="uil fs-8 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span
                                        class="me-2 uil" data-feather="shopping-bag"></span>Products</span></div>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ asset('apps/email/inbox.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>List</div>
                                </a></li>
                            <li><a class="dropdown-item" href="{{ asset('apps/email/email-detail.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Categories</div>
                                </a></li>

                        </ul>
                    </li>


                </ul>
            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-cube"></span>Users</a>
                <ul class="dropdown-menu navbar-dropdown-caret">

                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="star"></span>Admins</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="users"></span>Staffs</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="user"></span>Customers</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="message-square"></span>Reviews</div>
                        </a></li>

                </ul>
            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-cube"></span>Finance</a>
                <ul class="dropdown-menu navbar-dropdown-caret">

                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="file-text"></span>Tax</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="calendar"></span>Staff Earnings</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="gift"></span>Promotion</div>
                        </a></li>

                </ul>
            </li>



            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-cube"></span>Reports</a>
                <ul class="dropdown-menu navbar-dropdown-caret">


                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="clipboard"></span>Audit Logs</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="pie-chart"></span>Daily Bookings</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="bar-chart"></span>Order Reports</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="monitor"></span>Overall Bookings</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="inbox"></span>Staff Payouts</div>
                        </a></li>
                    <li><a class="dropdown-item" href="{{ asset('apps/chat.html') }}">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="list"></span>Staff Services</div>
                        </a></li>
                    <li class="dropdown"><a class="dropdown-item dropdown-toggle" id="email" href="#"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <div class="dropdown-item-wrapper"><span
                                    class="uil fs-8 uil-angle-right lh-1 dropdown-indicator-icon"></span><span><span
                                        class="me-2 uil" data-feather="compass"></span>Location</span></div>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ asset('apps/email/inbox.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Cities</div>
                                </a></li>
                            <li><a class="dropdown-item" href="{{ asset('apps/email/email-detail.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>States</div>
                                </a></li>
                            <li><a class="dropdown-item" href="{{ asset('apps/email/email-detail.html') }}">
                                    <div class="dropdown-item-wrapper"><span class="me-2 uil"></span>Country</div>
                                </a></li>

                        </ul>
                    </li>
                </ul>
            </li>

            <li class="nav-item dropdown"><a class="nav-link dropdown-toggle lh-1" href="#!" role="button"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                    aria-expanded="false"><span class="uil fs-8 me-2 uil-chart-pie"></span>System</a>
                <ul class="dropdown-menu navbar-dropdown-caret">
                    <li><a class="dropdown-item" href="index.html">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="bell"></span>Notifications</div>
                        </a></li>
                    <li><a class="dropdown-item" href="index.html">
                            <div class="dropdown-item-wrapper"><span class="me-2 uil"
                                    data-feather="settings"></span>Settings</div>
                        </a></li>

                </ul>
            </li>

        </ul>
    </div>
    <ul class="navbar-nav navbar-nav-icons flex-row">

        {{-- colortheme-changer --}}
        <li class="nav-item">
            <div class="theme-control-toggle fa-icon-wait px-2"><input
                    class="form-check-input ms-0 theme-control-toggle-input" type="checkbox"
                    data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" /><label
                    class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle"
                    data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon"
                        data-feather="moon"></span></label><label
                    class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle"
                    data-bs-toggle="tooltip" data-bs-placement="left" title="Switch theme"><span class="icon"
                        data-feather="sun"></span></label></div>
        </li>

        {{-- notfication-items --}}
        <li class="nav-item dropdown">
            <a class="nav-link" href="#" style="min-width: 2.25rem" role="button" data-bs-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false" data-bs-auto-close="outside"><span data-feather="bell"
                    style="height:20px;width:20px;"></span></a>
            <div class="dropdown-menu dropdown-menu-end notification-dropdown-menu py-0 shadow border navbar-dropdown-caret"
                id="navbarDropdownNotfication" aria-labelledby="navbarDropdownNotfication">
                <div class="card position-relative border-0">
                    <div class="card-header p-2">
                        <div class="d-flex justify-content-between">
                            <h5 class="text-body-emphasis mb-0">Notificatons</h5><button
                                class="btn btn-link p-0 fs-9 fw-normal" type="button">Mark all as read</button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="scrollbar-overlay" style="height: 27rem;">
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative read border-bottom">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3"><img class="rounded-circle"
                                                src="{{ asset('assets/img/team/40x40/30.webp') }}" alt="" />
                                        </div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Jessie Samson</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>💬</span>Mentioned you in a comment.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10">10m</span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">10:41 AM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative unread border-bottom">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3">
                                            <div class="avatar-name rounded-circle"><span>J</span></div>
                                        </div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Jane Foster</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>📅</span>Created an event.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10">20m</span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">10:20 AM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative unread border-bottom">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3"><img
                                                class="rounded-circle avatar-placeholder"
                                                src="{{ asset('assets/img/team/40x40/avatar.webp') }}"
                                                alt="" /></div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Jessie Samson</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>👍</span>Liked your comment.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10">1h</span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">9:30 AM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative unread border-bottom">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3"><img class="rounded-circle"
                                                src="{{ asset('assets/img/team/40x40/57.webp') }}" alt="" />
                                        </div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Kiera Anderson</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>💬</span>Mentioned you in a comment.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10"></span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">9:11 AM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative unread border-bottom">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3"><img class="rounded-circle"
                                                src="{{ asset('assets/img/team/40x40/59.webp') }}" alt="" />
                                        </div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Herman Carter</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>👤</span>Tagged you in a comment.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10"></span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">10:58 PM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-2 px-sm-3 py-3 notification-card position-relative read ">
                                <div class="d-flex align-items-center justify-content-between position-relative">
                                    <div class="d-flex">
                                        <div class="avatar avatar-m status-online me-3"><img class="rounded-circle"
                                                src="{{ asset('assets/img/team/40x40/58.webp') }}" alt="" />
                                        </div>
                                        <div class="flex-1 me-sm-3">
                                            <h4 class="fs-9 text-body-emphasis">Benjamin Button</h4>
                                            <p class="fs-9 text-body-highlight mb-2 mb-sm-3 fw-normal"><span
                                                    class='me-1 fs-10'>👍</span>Liked your comment.<span
                                                    class="ms-2 text-body-quaternary text-opacity-75 fw-bold fs-10"></span>
                                            </p>
                                            <p class="text-body-secondary fs-9 mb-0"><span
                                                    class="me-1 fas fa-clock"></span><span class="fw-bold">10:18 AM
                                                </span>August 7,2021</p>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block"><button
                                            class="btn fs-10 btn-sm dropdown-toggle dropdown-caret-none transition-none notification-dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" data-boundary="window"
                                            aria-haspopup="true" aria-expanded="false"
                                            data-bs-reference="parent"><span
                                                class="fas fa-ellipsis-h fs-10 text-body"></span></button>
                                        <div class="dropdown-menu dropdown-menu-end py-2"><a class="dropdown-item"
                                                href="#!">Mark as unread</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer p-0 border-top border-translucent border-0">
                        <div class="my-2 text-center fw-bold fs-10 text-body-tertiary text-opactity-85"><a
                                class="fw-bolder" href="pages/notifications.html">Notification history</a></div>
                    </div>
                </div>
            </div>
        </li>

        {{-- shortcut-items --}}
        <li class="nav-item dropdown">
            <a class="nav-link" id="navbarDropdownNindeDots" href="#" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" data-bs-auto-close="outside"
                aria-expanded="false"><svg width="16" height="16" viewbox="0 0 16 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                    <circle cx="2" cy="8" r="2" fill="currentColor"></circle>
                    <circle cx="2" cy="14" r="2" fill="currentColor"></circle>
                    <circle cx="8" cy="8" r="2" fill="currentColor"></circle>
                    <circle cx="8" cy="14" r="2" fill="currentColor"></circle>
                    <circle cx="14" cy="8" r="2" fill="currentColor"></circle>
                    <circle cx="14" cy="14" r="2" fill="currentColor"></circle>
                    <circle cx="8" cy="2" r="2" fill="currentColor"></circle>
                    <circle cx="14" cy="2" r="2" fill="currentColor"></circle>
                </svg></a>
            <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-nine-dots shadow border"
                aria-labelledby="navbarDropdownNindeDots">
                <div class="card bg-body-emphasis position-relative border-0">
                    <div class="card-body pt-3 px-3 pb-0 overflow-auto scrollbar" style="height: 20rem;">
                        <div class="row text-center align-items-center gx-0 gy-0">
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/behance.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Behance</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/google-cloud.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Cloud</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/slack.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Slack</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/gitlab.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Gitlab</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/bitbucket.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">BitBucket</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/google-drive.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Drive</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/trello.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Trello</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/figma.webp') }}"
                                        alt="" width="20" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Figma</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/twitter.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Twitter</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/pinterest.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Pinterest</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/ln.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Linkedin</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/google-maps.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Maps</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/google-photos.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Photos</p>
                                </a></div>
                            <div class="col-4"><a
                                    class="d-block bg-body-secondary-hover p-2 rounded-3 text-center text-decoration-none mb-3"
                                    href="#!"><img src="{{ asset('assets/img/nav-icons/spotify.webp') }}"
                                        alt="" width="30" />
                                    <p class="mb-0 text-body-emphasis text-truncate fs-10 mt-1 pt-1">Spotify</p>
                                </a></div>
                        </div>
                    </div>
                </div>
            </div>
        </li>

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
</nav>
