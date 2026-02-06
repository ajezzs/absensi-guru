<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .scan-btn {
            font-size: 1.2rem;
            padding: 20px;
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand">
            👤 {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

{{-- CONTENT --}}
<div class="container mt-4">

    {{-- TANGGAL --}}
    <div class="text-center mb-3">
        <h5 class="fw-bold">{{ now()->translatedFormat('l, d F Y') }}</h5>
        <small class="text-muted">Sistem Absensi Guru</small>
    </div>

    {{-- STATUS CARD --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h6>Status Absensi Hari Ini</h6>
            <span class="badge bg-warning text-dark mt-2">
                Belum Absen
            </span>
        </div>
    </div>

    {{-- SCAN BUTTON --}}
    <div class="d-grid">
        <a href="{{ url('/guru/scan') }}" class="btn btn-success scan-btn">
            📷 Scan QR Absensi
        </a>
    </div>

    {{-- INFO --}}
    <div class="text-center mt-4 text-muted">
        <small>
            Pastikan kamera HP aktif <br>
            dan QR Code terlihat jelas
        </small>
    </div>

</div>

</body>
</html>
