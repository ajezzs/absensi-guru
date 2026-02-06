<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Scan QR Absensi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- HTML5 QR --}}
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body {
            background: #f4f6f9;
        }
        #reader {
            width: 100%;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a href="{{ route('guru.dashboard') }}" class="navbar-brand">
            ⬅ Kembali
        </a>
        <span class="navbar-text text-white">
            Scan QR Absensi
        </span>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body text-center">

            <h6 class="mb-3">Arahkan kamera ke QR Code</h6>

            <div id="reader"></div>

            <div class="alert alert-info mt-3">
                Pastikan QR Code terlihat jelas
            </div>

        </div>
    </div>

</div>

<script>
    const html5QrCode = new Html5Qrcode("reader");

    Html5Qrcode.getCameras().then(devices => {
        if (!devices || devices.length === 0) {
            alert("Kamera tidak ditemukan");
            return;
        }

        // Cari kamera belakang
        let cameraId = devices[0].id;
        devices.forEach(device => {
            if (
                device.label.toLowerCase().includes("back") ||
                device.label.toLowerCase().includes("rear") ||
                device.label.toLowerCase().includes("environment")
            ) {
                cameraId = device.id;
            }
        });

        html5QrCode.start(
            cameraId,
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            qrCodeMessage => {
                window.location.href = qrCodeMessage;
            },
            errorMessage => {
                // ignore scan errors
            }
        );
    }).catch(err => {
        alert("Tidak bisa mengakses kamera");
    });
</script>


</body>
</html>
