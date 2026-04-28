<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    @php
        $perusahaan = DB::table('perusahaans')
            ->where('id', Auth::user()->perusahaan_id)
            ->first();
    @endphp
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    @if ($perusahaan->nama_aplikasi)
        <title>{{ $perusahaan->nama_aplikasi }}</title>
    @else
        <title>Sistem Akuntansi</title>
    @endif

    <!-- Favicon -->
    @if ($perusahaan->logo)
        <link rel="shortcut icon" href="{{ asset($perusahaan->logo) }}" />
    @else
        <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" />
    @endif


    <!-- Library / Plugin Css Build -->
    <link rel="stylesheet" href="{{ asset('assets/css/core/libs.min.css') }}" />


    <!-- Hope Ui Design System Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/hope-ui.min.css?v=2.0.0') }}" />

    <!-- Custom Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.min.css?v=2.0.0') }}" />

    <!-- Dark Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/dark.min.css') }}" />

    <!-- Customizer Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/customizer.min.css') }}" />

    <!-- RTL Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/rtl.min.css') }}" />


</head>

<body class="  ">
    @include('sweetalert::alert')
    <span class="screen-darken"></span>
    <!-- loader Start -->
    <div id="loading">
        <div class="loader simple-loader">
            <div class="loader-body"></div>
        </div>
    </div>
    <!-- loader END -->
    <main class="main-content">
        <!--Nav Start-->
        <nav class="nav navbar navbar-expand-xl navbar-light iq-navbar">
            <div class="container-fluid navbar-inner">
                <button data-trigger="navbar_main" class="d-xl-none btn btn-primary rounded-pill p-1 pt-0"
                    type="button">
                    <svg width="20px" class="icon-20" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z"></path>
                    </svg>
                </button>
                <div class="col-lg-2 col-lg-3 navbar-brand">
                    <a href="{{ route('dashboard') }}" class="navbar-brand">
                        <!--Logo start-->
                        @if ($perusahaan->logo)
                            <img src="{{ asset($perusahaan->logo) }}" style="width: 50px" alt="">
                        @else
                            <img src="{{ asset('assets/images/logo.png') }}" style="width: 50px" alt="">
                        @endif

                        <!--logo End-->
                        @if ($perusahaan->nama_aplikasi)
                            <h4 class="logo-title">{{ $perusahaan->nama_aplikasi }}</h4>
                        @else
                            <h4 class="logo-title">Sistem Akuntansi</h4>
                        @endif

                    </a>
                </div>
                <!-- Horizontal Menu Start -->
                <nav id="navbar_main"
                    class="mobile-offcanvas nav navbar navbar-expand-xl hover-nav horizontal-nav mx-md-auto">
                    <div class="container-fluid">
                        <div class="offcanvas-header px-0">
                            <div class="navbar-brand ms-3">
                                <!--Logo start-->
                                <!--logo End-->

                                <!--Logo start-->
                                <div class="logo-main">
                                    <div class="logo-normal">
                                        <img src="{{ asset('assets/images/logo.png') }}" style="width: 50px"
                                            alt="">
                                    </div>
                                    <div class="logo-mini">
                                        <img src="{{ asset('assets/images/logo.png') }}" alt="">
                                    </div>
                                </div>
                                <!--logo End-->
                                <h4 class="logo-title">Sistem Akuntansi</h4>
                            </div>
                            <button class="btn-close float-end"></button>
                        </div>
                        <ul class="navbar-nav">
                            @if (auth()->user()->isOwner())
                                @include('components.owner-menu')
                            @else
                                @include('components.admin-menu')
                            @endif
                        </ul>
                    </div> <!-- container-fluid.// -->
                </nav>
                <!-- Sidebar Menu End --> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon">
                        <span class="navbar-toggler-bar bar1 mt-2"></span>
                        <span class="navbar-toggler-bar bar2"></span>
                        <span class="navbar-toggler-bar bar3"></span>
                    </span>
                </button>
                <div class="collapse navbar-collapse col-md-2" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link py-0 d-flex align-items-center" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (auth()->user()->isOwner() && auth()->user()->foto == null)
                                    <img src="{{ asset('assets/images/cat.png') }}" alt="User-Profile"
                                        class="theme-color-default-img img-fluid avatar avatar-50 avatar-rounded">
                                @elseif(auth()->user()->isOwner())
                                    <img src="{{ asset('assets/images/' . auth()->user()->foto) }}" alt="User-Profile"
                                        class="theme-color-default-img img-fluid avatar avatar-50 avatar-rounded">
                                @elseif(auth()->user()->isAdmin() && auth()->user()->foto == null)
                                    <img src="{{ asset('assets/images/man.png') }}" alt="User-Profile"
                                        class="theme-color-default-img img-fluid avatar avatar-50 avatar-rounded">
                                @elseif(auth()->user()->isAdmin())
                                    <img src="{{ asset('assets/images/' . auth()->user()->foto) }}" alt="User-Profile"
                                        class="theme-color-default-img img-fluid avatar avatar-50 avatar-rounded">
                                @endif
                                <div class="caption ms-3 d-none d-md-block">
                                    <h6 class="mb-0 caption-title">{{ Auth::user()->nama_pengguna }}</h6>
                                    @if (Auth::user()->role == 'owner')
                                        <p class="mb-0 caption-sub-title">
                                            Pemilik
                                        </p>
                                    @else
                                        <p class="mb-0 caption-sub-title">
                                            Staf Keuangan
                                        </p>
                                    @endif
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile') }}">Profil</a></li>
                                @if (auth()->user()->isOwner())
                                    <li><a class="dropdown-item" href="{{ route('profil-perusahaan') }}">Profil
                                            Perusahaan</a></li>
                                @endif
                                <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-responsive-nav-link>
                            </form>
                        </li>
                    </ul>
                    </li>
                    </ul>
                </div>
            </div>
        </nav> <!--Nav End-->
        <div class="conatiner-fluid content-inner pb-0">
            @yield('content')
        </div>

        <!-- Footer Section Start -->
        <footer class="footer">
            <div class="footer-body">
                <ul class="left-panel list-inline mb-0 p-0">

                </ul>
                <div class="right-panel">
                    ©
                    <script>
                        document.write(new Date().getFullYear())
                    </script>
                </div>
            </div>
        </footer>
        <!-- Footer Section End -->
    </main>
    @stack('scr')
    <!-- Library Bundle Script -->
    <script src="{{ asset('assets/js/core/libs.min.js') }}"></script>

    <!-- External Library Bundle Script -->
    <script src="{{ asset('assets/js/core/external.min.js') }}"></script>

    <!-- Widgetchart Script -->
    <script src="{{ asset('assets/js/charts/widgetcharts.js') }}"></script>

    <!-- mapchart Script -->
    <script src="{{ asset('assets/js/charts/vectore-chart.js') }}"></script>
    <script src="{{ asset('assets/js/charts/dashboard.js') }}"></script>

    <!-- fslightbox Script -->
    <script src="{{ asset('assets/js/plugins/fslightbox.js') }}"></script>

    <!-- Settings Script -->


    <!-- Slider-tab Script -->
    <script src="{{ asset('assets/js/plugins/slider-tabs.js') }}"></script>

    <!-- Form Wizard Script -->
    <script src="{{ asset('assets/js/plugins/form-wizard.js') }}"></script>

    <!-- AOS Animation Plugin-->

    <!-- App Script -->
    <script src="{{ asset('assets/js/hope-ui.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
