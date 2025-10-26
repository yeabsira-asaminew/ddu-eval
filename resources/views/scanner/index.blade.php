@extends('layouts.feedback')

@section('title', __('scanner.title'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 d-flex align-items-center justify-content-between">
                <h5 class="m-0" style="color: #fff;">
    <i class="bi bi-qr-code-scan me-2" style="color: #fff;"></i>
    {{ __('scanner.scan_employee_qr') }}
</h5>
<button class="btn btn-sm" onclick="startScanner()" 
        style="color: #fff; border: 1px solid #fff;">
    <i class="bi bi-arrow-clockwise me-1" style="color: #fff;"></i>
    {{ __('scanner.restart') }}
</button>

            </div>

            <div class="card-body text-center">
                <p class="text-muted mb-4">{{ __('scanner.instruction') }}</p>
                
                <div id="reader" class="border rounded small-shadow mx-auto" style="max-width: 350px;"></div>

                <div id="result" class="mt-4"></div>

                <button id="startBtn" class="btn btn-primary mt-3" onclick="startScanner()">
                    <i class="bi bi-play-circle me-2"></i>{{ __('scanner.start_scanning') }}
                </button>
            </div>

            <div class="card-footer text-center text-muted small bg-white border-top-0">
                {{ __('scanner.footer_note') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrcodeScanner;

    function startScanner() {
        document.getElementById('result').innerHTML = `
            <div class="text-muted small mb-2">
                <i class="bi bi-camera-video me-1"></i>{{ __('scanner.initializing_camera') }}
            </div>
        `;
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().catch(err => console.error("Failed to clear:", err));
        }

        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    function onScanSuccess(decodedText, decodedResult) {
        html5QrcodeScanner.clear();
        document.getElementById('result').innerHTML = `
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="bi bi-hourglass-split me-2"></i> {{ __('scanner.processing') }}
            </div>
        `;

        fetch('{{ route("scanner.decode") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code: decodedText })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                window.location.href = data.redirect;
            } else {
                document.getElementById('result').innerHTML = `
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i> ${data.message}
                    </div>
                    <button class="btn btn-outline-primary mt-2" onclick="startScanner()">
                        <i class="bi bi-arrow-clockwise me-1"></i>{{ __('scanner.try_again') }}
                    </button>
                `;
            }
        })
        .catch(error => {
            document.getElementById('result').innerHTML = `
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-octagon me-2"></i>{{ __('scanner.error_processing') }}
                </div>
                <button class="btn btn-outline-primary mt-2" onclick="startScanner()">
                    <i class="bi bi-arrow-repeat me-1"></i>{{ __('scanner.retry') }}
                </button>
            `;
        });
    }

    function onScanFailure(error) {
        // Quietly handle scanning failures
    }

    document.addEventListener("DOMContentLoaded", startScanner);
</script>
@endpush
