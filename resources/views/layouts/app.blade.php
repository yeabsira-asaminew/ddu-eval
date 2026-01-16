<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>@yield('title') | DDU Evaluation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Yeabsira A." name="Developer" />
    <link rel="shortcut icon" href="{{ asset('assets/favicon/favicon.ico') }}">


    <!-- Styles / Scripts -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">

    <!-- FontAwesome -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    @vite(['resources/css/sb-admin-2.min.css'])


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

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>

                </div>
            </div>
        </div>
    </div>





    @auth
    @foreach(auth()->user()->receivedNotifications()->take(5)->get() as $notification)
    <!-- Notification Modal -->
    <div class="modal fade" id="notificationModal{{ $notification->id }}" tabindex="-1" role="dialog" aria-labelledby="notificationModalLabel{{ $notification->id }}" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel{{ $notification->id }}">{{ $notification->title }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>From:</strong> {{ $notification->sender->name ?? 'System' }}</p>
                    <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $notification->type)) }}</p>
                    <p><strong>Sent:</strong> {{ $notification->created_at->format('M j, Y \a\t g:i A') }}</p>
                    <p><strong>Message:</strong></p>
                    <p>{{ $notification->message }}</p>
                    @if($notification->url)
                    <p><strong>Link:</strong> <a href="{{ $notification->url }}">{{ $notification->url }}</a></p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    @if($notification->url)
                    <a href="{{ $notification->url }}" class="btn btn-primary">View Details</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endauth

    @vite(['resources/js/app.js'])

    <!-- Vendor JS -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

   
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Sortable JS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
    
    
    @stack('scripts')
</body>

</html>
