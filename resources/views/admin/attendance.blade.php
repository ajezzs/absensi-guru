@extends('admin.layouts.app')
@section('title','Data Presensi')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">Data Presensi Guru</h4>

    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $tanggal }}">
            </div>
            <div class="col">
                <button class="btn btn-primary">
                    Filter
                </button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->date }}</td>
                            <td>{{ $item->check_in }}</td>
                            <td>
                                @if($item->status == 'hadir')
                                    <span class="badge badge-success">Hadir</span>
                                @else
                                    <span class="badge badge-warning">Terlambat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Tidak ada data presensi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
