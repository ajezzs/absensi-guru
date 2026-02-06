<h2>✅ Absensi Berhasil</h2>

<p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
<p><strong>Tanggal:</strong> {{ $attendance->date }}</p>
<p><strong>Jam Masuk:</strong> {{ $attendance->check_in }}</p>
<p><strong>Status:</strong> {{ strtoupper($attendance->status) }}</p>

<a href="/guru/dashboard">Kembali ke Dashboard</a>
