<!DOCTYPE html>
<html lang="es" id="sidebar">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistema Estudio Enfermeria</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/x-icon" />

    <!-- PWA  -->
    <meta name="theme-color" content="#fd6c2d" />
    <link rel="apple-touch-icon" href="{{ asset('logo_logo.png') }}">
    <link rel="manifest" href="{{ asset('/manifest.json') }}">

    <!-- Fonts and icons -->
    <script src="{{ asset('style/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Lato:300,400,700,900"]
            },
            custom: {
                urls: ["{{ asset('style/css/fonts.min.css') }}"]
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('style/css/bootstrap.min.css') }}">

    @vite('resources/js/app.js')
</head>

<body>

    <div id="app">
        <router-view />
    </div>

    <!--   Core JS Files   -->
    <script src="{{ asset('style/js/core/jquery.3.2.1.min.js') }}"></script>
    <script src="{{ asset('style/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('style/js/core/bootstrap.min.js') }}" defer></script>

    <!-- jQuery UI -->
    <script src="{{ asset('style/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('style/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('style/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    {{-- <script src="{{ asset('style/js/plugin/chart.js/chart.min.js') }}"></script> --}}

    <!-- jQuery Sparkline -->
    <script src="{{ asset('style/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    {{-- <script src="{{ asset('style/js/plugin/chart-circle/circles.min.js') }}"></script> --}}

    <!-- Datatables -->
    {{-- <script src="{{ asset('style/js/plugin/datatables/datatables.min.js') }}"></script> --}}

    <script src="{{ asset('style/js/intranet/isotope.js') }}"></script>
    <script src="{{ asset('style/js/intranet/slick.js') }}"></script>
    <script src="{{ asset('style/js/intranet/accordions.js') }}"></script>
    {{-- <script src="{{ asset('style/js/intranet/scrollreveal.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('style/js/intranet/waypoints.min.js') }}"></script> --}}
    {{-- <script src="{{ asset('style/js/intranet/imgfix.min.js') }}"></script>  --}}
    {{-- <script src="{{ asset('style/js/intranet/lightbox.js') }}"></script>  --}}

    <!-- Sweet Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('/sw.js') }}"></script>
    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function(reg) {
                console.log("Service worker has been registered for scope: " + reg.scope);
            });
        }
    </script>

    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
    </script>

    <script src="https://kit.fontawesome.com/267f04779f.js" crossorigin="anonymous"></script>

    <!-- Atlantis JS -->
    <script src="{{ asset('style/js/atlantis.min.js') }}"></script>
</body>

</html>
