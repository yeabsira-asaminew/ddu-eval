<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | DDUDCB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Yeabsira A." name="Developer" />
    <link rel="shortcut icon" href="{{ asset('assets/favicon/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>

    <!-- Styles / Scripts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">

    @vite(['resources/css/sb-admin-2.min.css', 
    'resources/css/vendor/fontawesome-free/css/all.min.css'])

</head>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">
                <!-- Topbar -->
                @include('layouts.topbar')
                <!-- Main Content -->
                @yield('content')
                <!-- End of Main Content -->
            </div>


            <!-- Footer -->
            @include('layouts.footer')

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

 @vite(['resources/css/sb-admin-2.min.css', 
 'resources/css/vendor/fontawesome-free/css/all.min.css', 
 'resources/js/app.js', 'resources/js/sb-admin-2.min.js', 
 'resources/js/vendor/jquery.min.js', 
 'resources/js/vendor/bootstrap.bundle.min.js',
  'resources/js/vendor/jquery.easing.min.js'])

   

    @stack('scripts')
</body>

</html>
