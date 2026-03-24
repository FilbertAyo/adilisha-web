<header class="pc-header">
    <div class="header-wrapper">
        <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <!-- ======= Menu collapse Icon ===== -->
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="dropdown pc-h-item d-inline-flex d-md-none">
                    <a class="pc-head-link dropdown-toggle arrow-none m-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="ti ti-search"></i>
                    </a>
                    <div class="dropdown-menu pc-h-dropdown drp-search">
                        <form class="px-3">
                            <div class="form-group mb-0 d-flex align-items-center">
                                <i data-feather="search"></i>
                                <input type="search" class="form-control border-0 shadow-none"
                                    placeholder="Search here. . .">
                            </div>
                        </form>
                    </div>
                </li>
                <li class="pc-h-item d-none d-md-inline-flex">
                    <form class="header-search">
                        <i data-feather="search" class="icon-search"></i>
                        <input type="search" class="form-control" placeholder="Search here. . .">
                    </form>
                </li>
            </ul>
        </div>
        <!-- [Mobile Media Block end] -->
        <div class="ms-auto">
            <ul class="list-unstyled">
                @if(request()->routeIs('dashboard'))
                    <li class="pc-h-item me-2">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="offcanvas"
                            data-bs-target="#dashboardShortcutsOffcanvas" aria-controls="dashboardShortcutsOffcanvas">
                            <i class="ti ti-bolt me-1"></i> Shortcuts
                        </button>
                    </li>
                @endif
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="ti ti-mail"></i>
                    </a>
                    <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header d-flex align-items-center justify-content-between">
                            <h5 class="m-0">Messages</h5>
                            <a href="#!" class="pc-head-link bg-transparent" aria-label="Close"><i
                                    class="ti ti-x text-danger"></i></a>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-header px-0 text-wrap header-notification-scroll position-relative"
                            style="max-height: calc(100vh - 215px)">
                            <div class="list-group list-group-flush w-100">
                                <div class="list-group-item border-0">
                                    <div class="d-flex align-items-center text-muted py-2 px-3">
                                        <i class="ti ti-inbox me-2"></i>
                                        <span class="small mb-0">No new messages</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                    
                    </div>
                </li>
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
                      <span>{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex mb-1">
                            
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                                    <span>{{ Auth::user()->email }}</span>
                                </div>
                               
                            </div>
                        </div>
                        <ul class="nav drp-tabs nav-fill nav-tabs" id="headerUserDrpTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="header-drp-t1" data-bs-toggle="tab"
                                    data-bs-target="#header-drp-tab-1" type="button" role="tab"
                                    aria-controls="header-drp-tab-1" aria-selected="true">
                                    <i class="ti ti-user"></i> Profile
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="header-drp-t2" data-bs-toggle="tab"
                                    data-bs-target="#header-drp-tab-2" type="button" role="tab"
                                    aria-controls="header-drp-tab-2" aria-selected="false">
                                    <i class="ti ti-settings"></i> Setting
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content" id="headerUserDrpTabContent">
                            <div class="tab-pane fade show active" id="header-drp-tab-1" role="tabpanel"
                                aria-labelledby="header-drp-t1" tabindex="0">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-edit-circle"></i>
                                    <span>Edit profile</span>
                                </a>
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-user"></i>
                                    <span>Account</span>
                                </a>
                                <a href="{{ route('dashboard') }}" class="dropdown-item">
                                    <i class="ti ti-dashboard"></i>
                                    <span>Dashboard</span>
                                </a>
                                <a href="{{ route('logout') }}" class="dropdown-item"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="ti ti-power"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                            <div class="tab-pane fade" id="header-drp-tab-2" role="tabpanel"
                                aria-labelledby="header-drp-t2" tabindex="0">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-user"></i>
                                    <span>Account settings</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ti ti-help"></i>
                                    <span>Support</span>
                                </a>
                                <a href="#!" class="dropdown-item">
                                    <i class="ti ti-lock"></i>
                                    <span>Privacy</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="d-none">
        @csrf
    </form>
</header>
