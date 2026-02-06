@extends('admin.layouts.app')

@section('title','QR Code Absensi')

@push('css')
<style>
.qr-container {
    height: calc(100vh - 120px);
    display: flex;
    justify-content: center;
    align-items: center;
}

.qr-box {
    text-align: center;
    padding: 30px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 0 20px rgba(0,0,0,.15);
}

.qr-box h2 {
    margin-bottom: 10px;
    font-weight: bold;
}

.qr-box p {
    color: #666;
}

.qr-img img {
    width: 300px;
}
</style>
@endpush

@section('content')
<div class="container-fluid">

    <div class="qr-container">
        <div class="qr-box">

            <h2>SCAN QR ABSENSI</h2>
            <p>Silakan guru scan QR Code menggunakan HP</p>

            <div class="qr-img my-3">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data={{ url('/absen/'.$qrcode->token) }}"
                    alt="QR Code">
            </div>

            <div class="alert alert-info mt-3 text-center">
    <h5>QR berlaku selama</h5>
    <h2 id="countdown" class="font-weight-bold text-danger">
        --:--
    </h2>
</div>

            <a href="/admin/qrcode" class="btn btn-primary mt-2">
                🔄 Generate Ulang
            </a>

        </div>
    </div>

</div>
@endsection
@push('js')
<script>
    const expiredAt = new Date("{{ $qrcode->expired_at->format('Y-m-d H:i:s') }}").getTime();

    const countdownEl = document.getElementById('countdown');

    const timer = setInterval(() => {
        const now = new Date().getTime();
        const distance = expiredAt - now;

        if (distance <= 0) {
            clearInterval(timer);
            countdownEl.innerHTML = "QR EXPIRED";

            // auto refresh QR
            setTimeout(() => {
                window.location.reload();
            }, 1000);
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        countdownEl.innerHTML =
            String(minutes).padStart(2, '0') + ":" +
            String(seconds).padStart(2, '0');

    }, 1000);
</script>
@endpush

