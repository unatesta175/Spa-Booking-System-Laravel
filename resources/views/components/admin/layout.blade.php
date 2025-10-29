@props(['title'])

<!DOCTYPE html>
<html data-navigation-type="default" data-navbar-horizontal-shape="default" lang="en-US" dir="ltr">


<!-- Mirrored from prium.github.io/phoenix/v1.14.0/demo/combo-nav.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 11 Mar 2024 18:53:43 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Lunara Spa - {{ $title }}</title>

    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/faviconKSB.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicons/faviconKSB.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicons/faviconKSB.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/faviconKSB.png') }}">
    <link rel="manifest" href="{{ asset('assets/img/favicons/manifest.json') }}">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/favicons/mstile-150x150.png') }}">
    <meta name="theme-color" content="#ffffff">
    <script src="{{ asset('vendors/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('vendors/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link href="{{ asset('vendors/simplebar/simplebar.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('../../unicons.iconscout.com/release/v4.0.8/css/line.css') }}">
    <link href="{{ asset('assets/css/theme-rtl.min.css') }}" type="text/css" rel="stylesheet" id="style-rtl">
    <link href="{{ asset('assets/css/theme.min.css') }}" type="text/css" rel="stylesheet" id="style-default">
    <link href="{{ asset('assets/css/user-rtl.min.css') }}" type="text/css" rel="stylesheet" id="user-style-rtl">
    <link href="{{ asset('assets/css/user.min.css') }}" type="text/css" rel="stylesheet" id="user-style-default">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('vendors/sweetalert2/sweetalert2.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('vendors/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/datatables-select/css/select.bootstrap4.min.css') }}">

    <script>
        var phoenixIsRTL = window.config.config.phoenixIsRTL;
        if (phoenixIsRTL) {
            var linkDefault = document.getElementById('style-default');
            var userLinkDefault = document.getElementById('user-style-default');
            linkDefault.setAttribute('disabled', true);
            userLinkDefault.setAttribute('disabled', true);
            document.querySelector('html').setAttribute('dir', 'rtl');
        } else {
            var linkRTL = document.getElementById('style-rtl');
            var userLinkRTL = document.getElementById('user-style-rtl');
            linkRTL.setAttribute('disabled', true);
            userLinkRTL.setAttribute('disabled', true);
        }
    </script>
    <link href="{{ asset('vendors/leaflet/leaflet.css') }}" rel="stylesheet">
    <link href="{{ asset('vendors/leaflet.markercluster/MarkerCluster.css') }}" rel="stylesheet">
    <link href="{{ asset('vendors/leaflet.markercluster/MarkerCluster.Default.css') }}" rel="stylesheet">
    <link href="{{ asset('vendors/dropzone/dropzone.min.css') }}" rel="stylesheet" />
@stack('style')
</head>

<body>


    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">

        {{-- start of sidebar --}}
        <nav class="navbar navbar-vertical navbar-expand-lg" style="display:none;">
            <script>
                var navbarStyle = window.config.config.phoenixNavbarStyle;
                if (navbarStyle && navbarStyle !== 'transparent') {
                    document.querySelector('body').classList.add(`navbar-${navbarStyle}`);
                }
            </script>

            {{-- start of sidebar --}}
            <x-admin.sidebar />
            {{-- end of sidebar --}}

            {{-- start of navbar --}}
            <x-admin.navbar />
            {{-- start of navbar --}}



            <script>
                var navbarTopShape = window.config.config.phoenixNavbarTopShape;
                var navbarPosition = window.config.config.phoenixNavbarPosition;

                var body = document.querySelector('body');
                var navbarDefault = document.querySelector('#navbarDefault');
                var navbarTopNew = document.querySelector('#navbarTopNew');
                var navbarSlim = document.querySelector('#navbarSlim');
                var navbarTopSlimNew = document.querySelector('#navbarTopSlimNew');
                var navbarCombo = document.querySelector('#navbarCombo');

                var documentElement = document.documentElement;
                var navbarVertical = document.querySelector('.navbar-vertical');
                navbarCombo.removeAttribute('style');
                navbarVertical.removeAttribute('style');
                documentElement.setAttribute('data-navigation-type', 'combo');
            </script>

            <script>
                var navbarTopShape = window.config.config.phoenixNavbarTopShape;
                var navbarPosition = window.config.config.phoenixNavbarPosition;
                var body = document.querySelector('body');
                var navbarDefault = document.querySelector('#navbarDefault');
                var navbarTop = document.querySelector('#navbarTop');
                var topNavSlim = document.querySelector('#topNavSlim');
                var navbarTopSlim = document.querySelector('#navbarTopSlim');
                var navbarCombo = document.querySelector('#navbarCombo');
                var navbarComboSlim = document.querySelector('#navbarComboSlim');
                var dualNav = document.querySelector('#dualNav');

                var documentElement = document.documentElement;
                var navbarVertical = document.querySelector('.navbar-vertical');

                if (navbarPosition === 'dual-nav') {
                    topNavSlim.remove();
                    navbarTop.remove();
                    navbarVertical.remove();
                    navbarTopSlim.remove();
                    navbarCombo.remove();
                    navbarComboSlim.remove();
                    navbarDefault.remove();
                    dualNav.removeAttribute('style');
                    document.documentElement.setAttribute('data-navigation-type', 'dual');

                } else if (navbarTopShape === 'slim' && navbarPosition === 'vertical') {
                    navbarDefault.remove();
                    navbarTop.remove();
                    navbarTopSlim.remove();
                    navbarCombo.remove();
                    navbarComboSlim.remove();
                    topNavSlim.style.display = 'block';
                    navbarVertical.style.display = 'inline-block';
                    document.documentElement.setAttribute('data-navbar-horizontal-shape', 'slim');

                } else if (navbarTopShape === 'slim' && navbarPosition === 'horizontal') {
                    navbarDefault.remove();
                    navbarVertical.remove();
                    navbarTop.remove();
                    topNavSlim.remove();
                    navbarCombo.remove();
                    navbarComboSlim.remove();
                    navbarTopSlim.removeAttribute('style');
                    document.documentElement.setAttribute('data-navbar-horizontal-shape', 'slim');
                } else if (navbarTopShape === 'slim' && navbarPosition === 'combo') {
                    navbarDefault.remove();
                    navbarTop.remove();
                    topNavSlim.remove();
                    navbarCombo.remove();
                    navbarTopSlim.remove();
                    navbarComboSlim.removeAttribute('style');
                    navbarVertical.removeAttribute('style');
                    document.documentElement.setAttribute('data-navbar-horizontal-shape', 'slim');
                } else if (navbarTopShape === 'default' && navbarPosition === 'horizontal') {
                    navbarDefault.remove();
                    topNavSlim.remove();
                    navbarVertical.remove();
                    navbarTopSlim.remove();
                    navbarCombo.remove();
                    navbarComboSlim.remove();
                    navbarTop.removeAttribute('style');
                    document.documentElement.setAttribute('data-navigation-type', 'horizontal');
                } else if (navbarTopShape === 'default' && navbarPosition === 'combo') {
                    topNavSlim.remove();
                    navbarTop.remove();
                    navbarTopSlim.remove();
                    navbarDefault.remove();
                    navbarComboSlim.remove();
                    navbarCombo.removeAttribute('style');
                    navbarVertical.removeAttribute('style');
                    document.documentElement.setAttribute('data-navigation-type', 'combo');


                } else {
                    topNavSlim.remove();
                    navbarTop.remove();
                    navbarTopSlim.remove();
                    navbarCombo.remove();
                    navbarComboSlim.remove();
                    navbarDefault.removeAttribute('style');
                    navbarVertical.removeAttribute('style');
                }

                var navbarTopStyle = window.config.config.phoenixNavbarTopStyle;
                var navbarTop = document.querySelector('.navbar-top');
                if (navbarTopStyle === 'darker') {
                    navbarTop.setAttribute('data-navbar-appearance', 'darker');
                }

                var navbarVerticalStyle = window.config.config.phoenixNavbarVerticalStyle;
                var navbarVertical = document.querySelector('.navbar-vertical');
                if (navbarVerticalStyle === 'darker') {
                    navbarVertical.setAttribute('data-navbar-appearance', 'darker');
                }
            </script>



            <div class="content bg-body">

                {{-- header --}}
                <x-admin.header title="{{ $title }}" />

                {{-- start of content page --}}
                {{ $slot }}
                {{-- end of content page --}}


                {{-- footer --}}
                <x-admin.footer />
            </div>

            {{-- chat-widget --}}
            {{-- <x-admin.extra.chat-widget /> --}}

    </main><!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    {{-- customize-widget --}}
    {{-- <x-admin.extra.customization-widget /> --}}

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <!-- jQuery -->
    <script src="{{ asset('vendors/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendors/popper/popper.min.js') }}"></script> <!-- Popper.js for tooltips and popovers positioning -->
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script> <!-- Bootstrap framework for responsive UI components -->
    <script src="{{ asset('vendors/anchorjs/anchor.min.js') }}"></script> <!-- Anchor.js for smooth scrolling to links -->
    <script src="{{ asset('vendors/is/is.min.js') }}"></script> <!-- is.js for type checking and validation -->
    <script src="{{ asset('vendors/fontawesome/all.min.js') }}"></script> <!-- Font Awesome for vector icons and logos -->
    <script src="{{ asset('vendors/lodash/lodash.min.js') }}"></script> <!-- Lodash for utility functions like map, filter, etc. -->
    <script src="{{ asset('../../polyfill.io/v3/polyfill.min58be.js?features=window.scroll') }}"></script> <!-- Polyfill for browser compatibility -->
    <script src="{{ asset('vendors/list.js/list.min.js') }}"></script> <!-- List.js for search, sort, and filtering in lists -->
    <script src="{{ asset('vendors/feather-icons/feather.min.js') }}"></script> <!-- Feather icons for lightweight SVG icons -->
    <script src="{{ asset('vendors/dayjs/dayjs.min.js') }}"></script> <!-- Day.js for date manipulation and formatting -->
    <script src="{{ asset('assets/js/phoenix.js') }}"></script> <!-- Custom JS specific to the Phoenix theme/project -->
    <script src="{{ asset('vendors/echarts/echarts.min.js') }}"></script> <!-- ECharts for data visualization and charts -->
    <script src="{{ asset('vendors/leaflet/leaflet.js') }}"></script> <!-- Leaflet.js for interactive maps -->
    <script src="{{ asset('vendors/leaflet.markercluster/leaflet.markercluster.js') }}"></script> <!-- Leaflet plugin for clustering map markers -->
    <script src="{{ asset('vendors/leaflet.tilelayer.colorfilter/leaflet-tilelayer-colorfilter.min.js') }}"></script> <!-- Leaflet plugin for color filtering map tiles -->
    <script src="{{ asset('assets/js/ecommerce-dashboard.js') }}"></script> <!-- Custom JavaScript for the ecommerce dashboard -->
    <!-- SweetAlert2 -->
    <script src="{{ asset('vendors/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/css/preloader.js') }}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('vendors/datatables/jquery.dataTables.min.js') }}"></script>

    <script src="{{ asset('vendors/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-select/js/select.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('vendors/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('vendors/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('vendors/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('vendors/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('vendors/dropzone/dropzone.min.js') }}"></script>


    <!-- Page specific script -->
    <script src="{{ asset('assets/js/tables.js?id=' . rand()) }}"></script>
    @stack('script')



    <x-flash />
</body>


<!-- Mirrored from prium.github.io/phoenix/v1.14.0/demo/combo-nav.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 11 Mar 2024 18:53:44 GMT -->

</html>
