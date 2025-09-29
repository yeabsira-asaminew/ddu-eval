<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Attendance Scanner</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,900">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .scanner-container {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        #qr-video {
            width: 100%;
            height: auto;
            border-radius: 0.35rem;
            background-color: #000;
        }

        /* Vertical Scan Box (Whitish) */
        .scan-region {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            /* Narrow width */
            height: 80%;
            /* Tall height */
            border: 3px solid #fff;
            /* White border */
            border-radius: 0.5rem;
            box-shadow: 0 0 0 4000px rgba(255, 255, 255, 0.4);
            /* whitish overlay */
        }

        .scan-line {
            position: absolute;
            width: 100%;
            height: 3px;
            background: rgba(255, 255, 255, 0.9);
            animation: scan 2s linear infinite;
        }

        @keyframes scan {
            0% {
                top: 0;
            }

            100% {
                top: 100%;
            }
        }

        .camera-controls {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .result-card {
            transition: all 0.3s ease;
        }

        .table th {
            border-top: none;
            font-weight: 700;
            color: #4e73df;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-3"><i class="fas fa-qrcode mr-2"></i>QR Attendance Scanner</h4>

                        <div class="row">
                            <!-- Scanner -->
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-2">
                                    <div class="scanner-container">
                                        <video id="qr-video"></video>
                                        <div class="scan-region">
                                            <div class="scan-line"></div>
                                        </div>
                                    </div>
                                    <div class="camera-controls">
                                        <button id="switch-camera" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-sync-alt me-1"></i>Switch Camera
                                        </button>
                                        <button id="toggle-camera" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-pause me-1"></i>Pause
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mt-2 text-center">
                                        Aim your device camera at the QR code. Uses rear camera when available.
                                    </small>
                                </div>
                            </div>

                            <!-- Result + History -->
                            <div class="col-md-6">
                                <div id="scan-result" class="result-card d-none">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div
                                                        class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        Scanned Result
                                                    </div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="emp-name">—
                                                    </div>
                                                    <div class="mt-2 d-flex align-items-center">
                                                        <span class="mr-2">Status:</span>
                                                        <span class="badge badge-pill" id="emp-status">—</span>
                                                        <span class="ml-3" id="emp-session" title="Session"></span>
                                                    </div>
                                                    <div class="mt-2"><small id="emp-time"
                                                            class="text-muted">—</small></div>
                                                </div>
                                                <div class="col-auto">
                                                    <img id="emp-photo" class="rounded shadow" src=""
                                                        alt="" style="width:90px;height:90px;object-fit:cover;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="message" class="alert alert-info mt-3" style="display:none;"></div>

                                <div class="mt-4">
                                    <h6 class="text-secondary">Today's Scans</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped" id="today-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Code</th>
                                                    <th>Session</th>
                                                    <th>Status</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div><!-- row -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>

    <script>
        $(document).ready(function() {
            let scanner = null;
            let cameras = [];
            let currentCameraIndex = 0;
            let isScanning = true;

            function initScanner() {
                scanner = new Instascan.Scanner({
                    video: document.getElementById('qr-video'),
                    mirror: false,
                    backgroundScan: false,
                    refractoryPeriod: 3000,
                    scanPeriod: 1
                });

                scanner.addListener('scan', function(content) {
                    processScannedCode(content);
                });

                Instascan.Camera.getCameras().then(function(availableCameras) {
                    cameras = availableCameras;
                    if (cameras.length > 0) {
                        const rearCamera = cameras.find(c => c.name.toLowerCase().includes('back'));
                        startScanner(rearCamera || cameras[0]);
                        $('#switch-camera').toggle(cameras.length > 1);
                    } else {
                        showMessage('No cameras found.', 'danger');
                    }
                }).catch(function(error) {
                    showMessage('Error accessing camera: ' + error, 'danger');
                });
            }

            function startScanner(camera) {
                if (scanner) {
                    scanner.start(camera).then(() => {
                        currentCameraIndex = cameras.findIndex(cam => cam.id === camera.id);
                    }).catch(err => showMessage('Error starting scanner: ' + err, 'danger'));
                }
            }

            function switchCamera() {
                if (cameras.length > 1) {
                    currentCameraIndex = (currentCameraIndex + 1) % cameras.length;
                    startScanner(cameras[currentCameraIndex]);
                }
            }

            function toggleScanner() {
                if (isScanning) {
                    scanner.stop();
                    $('#toggle-camera').html('<i class="fas fa-play me-1"></i>Resume');
                    showMessage('Scanner paused', 'info');
                } else {
                    startScanner(cameras[currentCameraIndex]);
                    $('#toggle-camera').html('<i class="fas fa-pause me-1"></i>Pause');
                    $('#message').hide();
                }
                isScanning = !isScanning;
            }

            // 🔹 Process scanned QR code
            function processScannedCode(content) {
                showMessage('Processing QR code...', 'info');

                $.ajax({
                    url: "/attendance/store",
                    method: "POST",
                    data: {
                        qr_code: content,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        showResult(data);
                        addToScanHistory(data);
                        showMessage(data.message, 'success');
                    },
                    error: function(xhr) {
                        let msg = 'Unknown error occurred';

                        // Try to parse JSON from Laravel
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.error) {
                                msg = res.error;
                            } else if (res.message) {
                                msg = res.message;
                            }
                        } catch (e) {
                            // fallback to raw text
                            msg = xhr.responseText;
                        }

                        showMessage('Error recording attendance: ' + msg, 'danger');
                    }
                });
            }


            function showResult(data) {

                $('#scan-result').removeClass('d-none');
                $('#emp-name').text(
                    (data.employee?.first_name || 'Unknown') + ' ' + (data.employee?.middle_name || 'Unknown')
                );
                $('#emp-session').text(`• ${(data.session || '').toUpperCase()}`);
                $('#emp-time').text(data.time ? `Recorded at ${data.time}` : '');

                const statusBadge = $('#emp-status');
                statusBadge.removeClass().addClass('badge');
                switch (String(data.status).toLowerCase()) {
                    case 'present':
                        statusBadge.addClass('badge-success').text('PRESENT');
                        break;
                    case 'late':
                        statusBadge.addClass('badge-warning').text('LATE');
                        break;
                    case 'absent':
                        statusBadge.addClass('badge-danger').text('ABSENT');
                        break;
                    case 'exception':
                        statusBadge.addClass('badge-info').text('EXCEPTION');
                        break;
                    default:
                        statusBadge.addClass('badge-secondary').text(data.status || '—');
                }

                $('#emp-photo').attr('src', data.employee?.photo ||
                    `https://via.placeholder.com/90x90?text=No+Photo`);
            }

            function addToScanHistory(data) {
                const tbody = $('#today-table tbody');
                const rowCount = tbody.children().length;
                const row = `
      <tr>
        <td>${rowCount + 1}</td>
        <td>${(data.employee?.first_name || 'Unknown') + ' ' + (data.employee?.middle_name || 'Unknown')}</td>
        <td>${data.employee?.employee_code || 'N/A'}</td>
        <td>${(data.session || '').toUpperCase()}</td>
        <td><span class="badge ${getStatusBadgeClass(data.status)}">${(data.status || '').toUpperCase()}</span></td>
        <td>${data.time || 'N/A'}</td>
      </tr>`;
                tbody.prepend(row);
                if (tbody.children().length > 10) tbody.children().last().remove();
            }

            function getStatusBadgeClass(status) {
                switch (String(status).toLowerCase()) {
                    case 'present':
                        return 'badge-success';
                    case 'late':
                        return 'badge-warning';
                    case 'absent':
                        return 'badge-danger';
                    case 'exception':
                        return 'badge-info';
                    default:
                        return 'badge-secondary';
                }
            }

            function showMessage(message, type) {
                const alert = $('#message');
                alert.removeClass().addClass('alert alert-' + type).text(message).show();
                if (type === 'success') setTimeout(() => alert.fadeOut(), 3000);
            }

            $('#switch-camera').click(switchCamera);
            $('#toggle-camera').click(toggleScanner);
            initScanner();
        });
    </script>
</body>

</html>
