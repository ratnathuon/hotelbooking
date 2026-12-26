<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hotel') }} - Backend</title>

    <!-- Favicon -->
    <link href="{{ asset('favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('/theme/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/theme/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/theme/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('/theme/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('/theme/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Header Start -->
        <div class="container-fluid bg-dark px-0">
            <div class="row gx-0">
                <div class="col-lg-3 bg-dark d-none d-lg-block">
                    <a href="{{ route('pages.home') }}" class="navbar-brand w-100 h-100 m-0 p-0 d-flex align-items-center justify-content-center">
                        <h1 class="m-0 text-primary text-uppercase">Hotelier</h1>
                    </a>
                </div>
                <div class="col-lg-9">
                    <div class="row gx-0 bg-white d-none d-lg-flex">
                        <div class="col-lg-7 px-5 text-start">
                            <div class="h-100 d-inline-flex align-items-center py-2 me-4">
                                <i class="fa fa-envelope text-primary me-2"></i>
                                <p class="mb-0">info@example.com</p>
                            </div>
                            <div class="h-100 d-inline-flex align-items-center py-2">
                                <i class="fa fa-phone-alt text-primary me-2"></i>
                                <p class="mb-0">+012 345 6789</p>
                            </div>
                        </div>
                        <div class="col-lg-5 px-5 text-end">
                            <div class="d-inline-flex align-items-center py-2">
                                @auth
                                    <span class="me-2">{{ Auth::user()->name }}</span>
                                    @if (Auth::user()->role)
                                        <span class="badge {{ Auth::user()->role->badgeClass() }}">{{ Auth::user()->role->label() }}</span>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                    <nav class="navbar navbar-expand-lg bg-dark navbar-dark p-3 p-lg-0">
                        <a href="{{ route('pages.home') }}" class="navbar-brand d-block d-lg-none">
                            <h1 class="m-0 text-primary text-uppercase">Hotelier</h1>
                        </a>
                        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="navbar-nav mr-auto py-0">
                                <a href="{{ route('pages.home') }}" class="nav-item nav-link">Home</a>
                                <a href="{{ route('services.index') }}" class="nav-item nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Services</a>
                                <a href="{{ route('room-types.index') }}" class="nav-item nav-link {{ request()->routeIs('room-types.*') ? 'active' : '' }}">Room Types</a>
                                <a href="{{ route('rooms.index') }}" class="nav-item nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}">Rooms</a>
                                <a href="{{ route('backend.bookings.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.bookings.*') ? 'active' : '' }}">Bookings</a>
                                <a href="{{ route('backend.emails.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.emails.*') ? 'active' : '' }}">Emails</a>
                                @if (auth()->user()?->isAdmin())
                                    <a href="{{ route('users.index') }}" class="nav-item nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">Users &amp; Roles</a>
                                @endif
                            </div>
                            @auth
                                <a href="{{ route('logout') }}"
                                   class="btn btn-primary rounded-0 py-4 px-md-5 d-none d-lg-block"
                                   onclick="event.preventDefault(); document.getElementById('backend-logout-form').submit();">
                                    Logout<i class="fa fa-sign-out-alt ms-3"></i>
                                </a>
                                <form id="backend-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            @endauth
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Header End -->

        <!-- Page Header Start -->
        <div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('theme/img/carousel-1.jpg') }});">
            <div class="container-fluid page-header-inner py-5">
                <div class="container text-center pb-5">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Backend Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="{{ route('pages.home') }}">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Backend</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Page Header End -->
        @yield('content')
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/theme/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('/theme/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('/theme/js/main.js') }}"></script>
</body>

</html>
