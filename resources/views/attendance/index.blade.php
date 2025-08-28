<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance System</title>

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    @vite(['resources/css/sb-admin-2.min.css'])
</head>
<body class="container py-5">
    <h2>QR Attendance System</h2>

    <div class="row mt-4">
        <div class="col-md-6">
            <video id="camera" class="w-100 border border-secondary" autoplay></video>
        </div>
        <div class="col-md-6">
            <div id="employee-info" class="card d-none">
                <div class="card-body text-center">
                    <img id="employee-photo" class="img-thumbnail" style="width: 120px; height: 120px;">
                    <h4 id="employee-name" class="mt-3"></h4>
                    <p id="attendance-status" class="badge badge-success"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
        const scanner = new Html5Qrcode("camera");
        scanner.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: 250
            },
            qrCodeMessage => {
                fetch(`/attendance/record?code=${encodeURIComponent(qrCodeMessage)}`)
                    .then(res => res.json())
                    .then(data => {
                        $('#employee-info').removeClass('d-none');
                        $('#employee-photo').attr('src', data.photo);
                        $('#employee-name').text(data.name);
                        $('#attendance-status')
                            .text(data.status)
                            .removeClass().addClass('badge')
                            .addClass(data.status === 'Present' ? 'badge-success' : 
                                      data.status === 'Late' ? 'badge-warning' : 
                                      data.status === 'Special' ? 'badge-info' : 'badge-danger');
                    });
            },
            errorMessage => {
                console.error(errorMessage);
            }
        );
    </script>
</body>
</html>
