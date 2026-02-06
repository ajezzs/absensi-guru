<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Absensi Guru | SMK Contoh</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">SMK CONTOH</a>
        <div class="ms-auto">
            <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="bg-light py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Sistem Absensi Guru Berbasis QR Code</h1>
        <p class="text-muted mt-3">
            Mempermudah proses absensi guru secara cepat, aman, dan real-time
        </p>

        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">
                Login Guru
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">
                Login Admin
            </a>
        </div>
    </div>
</section>

{{-- FITUR --}}
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4">
                <h5 class="fw-bold">📷 Scan QR Code</h5>
                <p class="text-muted">
                    Guru cukup scan QR menggunakan HP
                </p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">⏱️ Real-Time</h5>
                <p class="text-muted">
                    Data kehadiran tercatat otomatis
                </p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">🔐 Aman</h5>
                <p class="text-muted">
                    QR Code memiliki waktu kedaluwarsa
                </p>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="bg-dark text-light py-3">
    <div class="container text-center">
        <small>
            © {{ date('Y') }} SMK Contoh | Sistem Absensi Guru
        </small>
    </div>
</footer>

</body>
</html>
