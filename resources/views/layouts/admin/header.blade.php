<div class="main-wrapper">

        {{-- NAVBAR: SAMA DENGAN CREATE --}}
        <header class="navbar-custom">
            <div class="navbar-left">

                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                        id="desktop-sidebar-toggle"
                        aria-label="Minimize Sidebar">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button class="sidebar-toggle-btn me-2"
                        id="sidebar-toggle"
                        aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="navbar-actions ms-auto">
                <div class="dropdown">
                    <button class="navbar-profile-btn dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            id="profile-dropdown">
                        <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
                             alt="Profile Image"
                             class="navbar-profile-img">
                        <span class="navbar-profile-name d-none d-md-inline ms-2">
                            Welcome Admin!
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2"
                        aria-labelledby="profile-dropdown">
                        <li class="dropdown-header text-uppercase fw-bold text-muted">
                            Welcome!
                        </li>
                        <li>
                            <a class="dropdown-item text-danger" href="#">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        
        {{-- PAGE HEADER --}}
     

        {{-- ALERT SUKSES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show customer-alert"
                 role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show customer-alert"
                 role="alert">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif