@php
use App\Models\User;
// Assigning user's role to $path

$path = Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role);
 // Determining user's image
$userImage = Auth::user()->image
    ? (Storage::exists(Auth::user()->image)
        ? asset('storage/' . Auth::user()->image)
        : Auth::user()->image)
    : null;
@endphp

<div class="collapse navbar-collapse" id="navbarVerticalCollapse">
    <!-- scrollbar removed-->
    <div class="navbar-vertical-content">
      <ul class="navbar-nav flex-column" id="navbarVerticalNav">
          {{-- main sb --}}
        <li class="nav-item">
          <!-- parent pages-->
          <div class="nav-item-wrapper"><a class="nav-link dropdown-indicator label-1" href="#nv-home" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-home">
              <div class="d-flex align-items-center">
                <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div><span class="nav-link-icon"><span data-feather="home"></span></span><span class="nav-link-text">Home</span>
              </div>
            </a>
            <div class="parent-wrapper label-1">
              <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-home">
                <li class="collapsed-nav-item-title d-none">Home</li>
                <li class="nav-item"><a class="nav-link {{ request()->is('*/dashboard') ? 'active' : '' }}" href="/{{ $path }}/dashboard" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-text">Dashboard</span></div>
                  </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->is('*/profile') ? 'active' : '' }}" href="/{{ $path }}/profile" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-text">Profile</span></div>
                  </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/project-management.html" data-bs-toggle="" aria-expanded="false">
                    <div class="d-flex align-items-center"><span class="nav-link-text">Calendar Bookings</span></div>
                  </a><!-- more inner pages-->
                </li>

              </ul>
            </div>
          </div>
        </li>
        <li class="nav-item">
            <!-- label-->
            <p class="navbar-vertical-label">Shop</p>
            <hr class="navbar-vertical-line" />
           <!-- parent pages-->
            <div class="nav-item-wrapper"><a class="nav-link {{ request()->is('*/appointments') ? 'active' : '' }} label-1" href="/{{ $path }}/appointments" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="calendar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Appointments</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="shopping-cart"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Orders</span></span></div>
              </a></div>


               <!-- parent pages-->
            <div class="nav-item-wrapper"><a class="nav-link dropdown-indicator label-1" href="#nv-social" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-social">
                <div class="d-flex align-items-center">
                  <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div><span class="nav-link-icon"><span data-feather="tag"></span></span><span class="nav-link-text">Services</span>
                </div>
              </a>
              <div class="parent-wrapper label-1">
                <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-social">
                  <li class="collapsed-nav-item-title d-none">List</li>
                  <li class="nav-item"><a class="nav-link " href="/{{ $path }}/service" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">List</span></div>
                    </a><!-- more inner pages-->
                  </li>
                  <li class="nav-item"><a class="nav-link" href="/{{ $path }}/service-category" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">Categories</span></div>
                    </a><!-- more inner pages-->
                  </li>
                  <li class="nav-item"><a class="nav-link" href="/{{ $path }}/service-tag" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">Tags</span></div>
                    </a><!-- more inner pages-->
                  </li>

                </ul>
              </div>
            </div>
            <div class="nav-item-wrapper"><a class="nav-link dropdown-indicator label-1" href="#nv-social" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-social">
                <div class="d-flex align-items-center">
                  <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div><span class="nav-link-icon"><span data-feather="package"></span></span><span class="nav-link-text">Products</span>
                </div>
              </a>
              <div class="parent-wrapper label-1">
                <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-social">
                  <li class="collapsed-nav-item-title d-none">Products</li>
                  <li class="nav-item"><a class="nav-link" href="{{ asset('apps/social/profile.html') }}" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">List</span></div>
                    </a><!-- more inner pages-->
                  </li>
                  <li class="nav-item"><a class="nav-link" href="{{ asset('apps/social/settings.html') }}" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">Categories</span></div>
                    </a><!-- more inner pages-->
                  </li>

                </ul>
              </div>
            </div>
          </li>


        <li class="nav-item">
            <!-- label-->
            <p class="navbar-vertical-label">Users</p>
            <hr class="navbar-vertical-line" />
            <!-- parent pages-->
            @can('admin')
            <div class="nav-item-wrapper"><a class="nav-link {{ request()->is('*/admin*') ? 'active' : '' }} label-1" href="/{{ $path }}/administrator" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="star"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Admins</span></span></div>
              </a></div><!-- parent pages-->
            @endcan
            @can('admin')
            <div class="nav-item-wrapper"><a class="nav-link {{ request()->is('*/staff*') ? 'active' : '' }} label-1" href="/{{ $path }}/staff" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="users"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Staffs</span></span></div>
              </a></div>
              @endcan


            <div class="nav-item-wrapper"><a class="nav-link {{ request()->is('*/customer*') ? 'active' : '' }} label-1" href="/{{ $path }}/customer" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="user"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Customers</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="/review" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="message-square"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Reviews</span></span></div>
              </a></div>


          </li>

          @can('admin')
        <li class="nav-item">
            <!-- label-->
            <p class="navbar-vertical-label">Finance</p>
            <hr class="navbar-vertical-line" />
            <!-- parent pages-->
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="file-text"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Tax</span></span></div>
              </a></div><!-- parent pages-->
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="calendar"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Staff Earnings</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="gift"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Promotion</span></span></div>
              </a></div>

          </li>
          @endcan
        <li class="nav-item">
            <!-- label-->
            <p class="navbar-vertical-label">Reports</p>
            <hr class="navbar-vertical-line" />
           <!-- parent pages-->

            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="pie-chart"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Daily Bookings</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="bar-chart"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Order Reports</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="monitor"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Overall Bookings</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="inbox"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Staff Payouts</span></span></div>
              </a></div>
            <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="list"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Staff Services</span></span></div>
              </a></div>
              @can('admin')
              <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="clipboard"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Audit Logs</span></span></div>
              </a></div>
               <!-- parent pages-->
            <div class="nav-item-wrapper"><a class="nav-link dropdown-indicator label-1" href="#nv-social" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-social">
                <div class="d-flex align-items-center">
                  <div class="dropdown-indicator-icon"><span class="fas fa-caret-right"></span></div><span class="nav-link-icon"><span data-feather="compass"></span></span><span class="nav-link-text">Location</span>
                </div>
              </a>
              <div class="parent-wrapper label-1">
                <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-social">
                  <li class="collapsed-nav-item-title d-none">Location</li>
                  <li class="nav-item"><a class="nav-link" href="{{ asset('apps/social/profile.html') }}" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">Cities</span></div>
                    </a><!-- more inner pages-->
                  </li>
                  <li class="nav-item"><a class="nav-link" href="{{ asset('apps/social/settings.html') }}" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">States</span></div>
                    </a><!-- more inner pages-->
                  </li>
                  <li class="nav-item"><a class="nav-link" href="{{ asset('apps/social/settings.html') }}" data-bs-toggle="" aria-expanded="false">
                      <div class="d-flex align-items-center"><span class="nav-link-text">Countries</span></div>
                    </a><!-- more inner pages-->
                  </li>
                </ul>
              </div>
            </div>
            @endcan
          </li>

          <li class="nav-item">
            <!-- label-->
            <p class="navbar-vertical-label">System</p>
            <hr class="navbar-vertical-line" />
           <!-- parent pages-->
           <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
            <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="bell"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">notifications</span></span></div>
          </a></div>
           <div class="nav-item-wrapper"><a class="nav-link label-1" href="{{ asset('apps/calendar.html') }}" role="button" data-bs-toggle="" aria-expanded="false">
                <div class="d-flex align-items-center"><span class="nav-link-icon"><span data-feather="settings"></span></span><span class="nav-link-text-wrapper"><span class="nav-link-text">Settings</span></span></div>
              </a></div>

          </li>


          </ul>
        </div>
  </div>
  <div class="navbar-vertical-footer"><button class="btn navbar-vertical-toggle border-0 fw-semibold w-100 white-space-nowrap d-flex align-items-center"><span class="uil uil-left-arrow-to-left fs-8"></span><span class="uil uil-arrow-from-right fs-8"></span><span class="navbar-vertical-footer-text ms-2">Collapsed View</span></button></div>
</nav>
