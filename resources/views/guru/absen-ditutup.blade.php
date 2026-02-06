@extends('guru.layouts.app')

@section('content')
<div class="container text-center mt-5">

    <h2 class="text-danger">Absensi Ditutup</h2>

    <p>
        Waktu absensi hanya dibuka pukul:
        <br>
        <strong>{{ $start }} - {{ $end }}</strong>
    </p>

    <p class="text-muted">
        Silakan hubungi admin jika ada kendala.
    </p>

</div>
@endsection
