@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <h3>Data Guru</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            <form method="POST" action="/admin/guru">
                @csrf
                <div class="row">
                    <div class="col">
                        <input name="name" class="form-control" placeholder="Nama Guru">
                    </div>
                    <div class="col">
                        <input name="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="col">
                        <input name="password" class="form-control" placeholder="Password">
                    </div>
                    <div class="col">
                        <button class="btn btn-primary">Tambah</button>
                    </div>
                </div>
            </form>

            <hr>

            <table class="table table-bordered mt-3">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                </tr>
                @foreach($gurus as $guru)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $guru->name }}</td>
                    <td>{{ $guru->email }}</td>
                </tr>
                @endforeach
            </table>

        </div>
    </div>

</div>
@endsection
