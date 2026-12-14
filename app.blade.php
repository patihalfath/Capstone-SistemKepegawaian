<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
    @include('layout/_partials/head')
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <link rel="stylesheet" href="{{ asset('css/batekhan-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-batekhan.css') }}">
    <script>let FF_FOUC_FIX;</script>
</head>

<body>
    <div id="app">
        <div class="main-wrapper">

            @guest
                @yield('auth')
            @endguest

            @auth
                {{-- Top Bar --}}
                @include('layout/_partials/topbar')

                {{-- Side Bar --}}
                @include('layout/_partials/sidebar')

                {{-- Main Content --}}
                <div class="main-content">
                    <section class="section">
                        @yield('konten-header')
                        <div class="section-body">
                            @yield('konten-main')
                        </div>
                    </section>
                </div>

                <footer class="main-footer">
                    <div class="footer-left" style="display:flex;align-items:center;gap:8px;">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="" style="height:20px;opacity:0.6;"
                             onerror="this.style.display='none'">
                        <span style="font-size:12px;color:#64748B;font-weight:500;">
                            © {{ date('Y') }} Kementerian Pertahanan Republik Indonesia · Batekhan v2.0
                        </span>
                    </div>
                    <div class="footer-right"></div>
                </footer>
            @endauth

        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/library/jquery.nicescroll/dist/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('assets/js/stisla.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/scripts.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script>
    // Ensure dropdown works properly
    $(document).ready(function() {
        // Re-initialize dropdowns
        $('.dropdown-toggle').dropdown();
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            customClass: { popup: 'rounded-xl' },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}",
                background: '#f0fff4',
                color: '#1a5c2a',
                iconColor: '#2e7d32',
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}",
                background: '#fff0f0',
                color: '#810202',
                iconColor: '#810202',
            });
        @endif

        @if (session('gagal'))
            Toast.fire({
                icon: 'warning',
                title: "{{ session('gagal') }}",
                background: '#fffbf0',
                color: '#7c5b0a',
                iconColor: '#C9A84C',
            });
        @endif
    });
    </script>

    @stack('scripts')
</body>
</html>
