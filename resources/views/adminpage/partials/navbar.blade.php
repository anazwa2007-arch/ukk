<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center" style="gap: 10px; width: auto;">
        <a href="/admin-dashboard" class="logo d-flex align-items-center" style="margin: 0;">
            <img src="{{ asset('assets/img/logoo.png') }}" width="100" style="max-height: 50px;" alt="">
        </a>
        <i class="bi bi-list toggle-sidebar-btn" style="margin: 0;"></i>
    </div><!-- End Logo -->


    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            <li class="nav-item dropdown pe-3">

                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    @if(auth()->user()->foto)
                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" 
                             style="aspect-ratio: 1/1; width: 36px; height: 36px; object-fit: cover;"
                             class="rounded-circle" 
                             alt="Profile"
                             onerror="this.onerror=null; this.src='{{ asset('assets/img/profilebakery.png') }}';">
                    @else
                        <img src="{{ asset('assets/img/profilebakery.png') }}" 
                             style="aspect-ratio: 1/1; width: 36px; height: 36px; object-fit: cover;"
                             class="rounded-circle" 
                             alt="Default Profile">
                    @endif
                    <span class="d-none d-md-block dropdown-toggle ps-2">{{ auth()->user()->name }}</span>
                </a><!-- End Profile Image Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6>{{ auth()->user()->name }}</h6>
                        <span>{{ auth()->user()->email }}</span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="/profile-admin">
                            <i class="bi bi-person"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <form action="/logout" method="post">
                            @csrf
                            <button type="submit" class="dropdown-item" data-toggle="modal">
                                <i class="mdi mdi-logout text-danger"></i>
                                logout
                            </button>
                        </form>
                    </li>

                </ul><!-- End Profile Dropdown Items -->
            </li><!-- End Profile Nav -->

        </ul>
    </nav><!-- End Icons Navigation -->

</header>
