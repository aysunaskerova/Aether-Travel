<div class="app-brand demo">
    <a href="" class="app-brand-link">

  <span class="app-brand-text text-uppercase demo menu-text fw-bolder ms-2">

        <img src="{{ asset("front/image/logo.jpg") }}" alt="layihe" class="img-fluid" style="max-height: 100px;">
</span>

    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
</div>

<div class="menu-inner-shadow"></div>
<ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item active">
        <a href="" class="menu-link">
            <i class="menu-icon tf-icons bx bx-home-circle"></i>
            <div data-i18n="Analytics">Aether Travel</div>
        </a>
    </li>


    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Səhifələr</span>
    </li>

    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Account Settings">Bələdçilər</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.guides.create')}}" class="menu-link">
                    <div data-i18n="Account">Bələdçi əlavə et</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{route('admin.guides.index')}}" class="menu-link">
                    <div data-i18n="Account">Bələdçiləri göstər</div>
                </a>
            </li>
        </ul>
    </li>
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Account Settings">Turlar</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.destination.create')}}" class="menu-link">
                    <div data-i18n="Account">Tur əlavə et</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{route('admin.destination.index')}}" class="menu-link">
                    <div data-i18n="Account">Turları göstər</div>
                </a>
            </li>
        </ul>
    </li>
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Account Settings">Paketlər</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.package.create')}}" class="menu-link">
                    <div data-i18n="Account">Paket əlavə et</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{route('admin.package.index')}}" class="menu-link">
                    <div data-i18n="Account">Paketləri göstər</div>
                </a>
            </li>
        </ul>
    </li>
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons bx bx-user"></i>
            <div data-i18n="Account Settings">Kateqoriyalar</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{route('admin.category.create')}}" class="menu-link">
                    <div data-i18n="Account">Kateqoriya əlavə et</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{route('admin.category.index')}}" class="menu-link">
                    <div data-i18n="Account">Kateqoriyaları göstər</div>
                </a>
            </li>
        </ul>
    </li>


</ul>
</aside>


<!-- / Menu -->

<!-- Layout container -->
<div class="layout-page">
    <!-- Navbar -->
    <nav
        class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar"
    >
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->
            <form action="#" method="GET">

                <div class="navbar-nav align-items-center">
                    <div class="nav-item d-flex align-items-center">
                        <i class="bx bx-search fs-4 me-2"></i>
                        <input
                            type="text"
                            name="query"
                            id="carNumber"
                            class="form-control"
                            placeholder="Axtar..."
                            aria-label="Search">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle position-relative" href="#" id="messagesDropdown"
                               role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-envelope fs-4"></i>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="messagesDropdown">

                                <li class="dropdown-item">Mesaj tapılmadı</li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item text-center" href="">Hamısını göstər</a>
                                </li>
                            </ul>
                        </li>


                    </div>
                </div>
            </form>
            <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->


                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{asset('admin/assets/img/avatars/1.png')}}" alt
                                 class="w-px-40 h-auto rounded-circle"/>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{asset('admin/assets/img/avatars/1.png')}}" alt
                                                 class="w-px-40 h-auto rounded-circle"/>
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block"></span>
                                        <small class="text-muted">#</small>
                                    </div>

                                </div>
                            </a>
                        </li>
                        <li>
                            <form action="" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bx bx-power-off me-2"></i>
                                    <span class="align-middle">Çıxış</span>
                                </button>
                            </form>

                        </li>
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>
    </nav>


    <!-- / Navbar -->
