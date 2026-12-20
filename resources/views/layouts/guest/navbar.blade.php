<!-- Topbar Start -->
<div class="container-fluid bg-primary py-3 d-none d-md-block">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white pr-3" href="#">FAQs</a>
                    <span class="text-white">|</span>
                    <a class="text-white px-3" href="#">Help</a>
                    <span class="text-white">|</span>
                    <a class="text-white pl-3" href="#">Support</a>
                </div>
            </div>
            <div class="col-md-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white px-3" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="text-white px-3" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="text-white px-3" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-white px-3" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="text-white pl-3" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative nav-bar p-0">
    <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow p-lg-0">
            <a href="{{ route('home') }}" class="navbar-brand d-block d-lg-none">
                <h1 class="m-0 text-primary"><span class="text-secondary">Sa</span>DaBi</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto py-0">
                    <a href="{{ route('home') }}"
                        class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('home') }}#about" class="nav-item nav-link">About</a>
                    <a href="{{ route('home') }}#product" class="nav-item nav-link">Product</a>
                    <a href="{{ route('home') }}#pesanan" class="nav-item nav-link">Pesanan</a>
                </div>
                <a href="{{ route('home') }}" class="navbar-brand m-0 d-flex align-items-center">
                    <img src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}" alt="Sadabi Donuts"
                        style="height: 45px;" class="mr-2 rounded-circle">
                    <h1 class="m-0 text-primary"><span class="text-secondary">Sa</span>DaBi</h1>
                </a>
                <div class="navbar-nav mr-auto py-0">
                    <a href="{{ route('home') }}#service" class="nav-item nav-link">Service</a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="nav-item nav-link">Dashboard</a>
                        @endif
                        <a href="{{ route('profile.edit') }}"
                            class="nav-item nav-link d-flex align-items-center {{ request()->routeIs('profile.*') ? 'active' : 'text-primary' }}">
                            <img src="{{ auth()->user()->fotoUrl() }}" alt="Foto profil"
                                class="rounded-circle mr-2" style="width: 30px; height: 30px; object-fit: cover;">
                            {{ auth()->user()->name }}
                            <span class="badge badge-secondary ml-1">{{ auth()->user()->roleLabel() }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline-flex align-items-center">
                            @csrf
                            <button type="submit" class="btn btn-link nav-item nav-link border-0">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="nav-item nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                        <a href="{{ route('register') }}"
                            class="nav-item nav-link {{ request()->routeIs('register') ? 'active' : '' }}">Register</a>
                    @endauth
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->
