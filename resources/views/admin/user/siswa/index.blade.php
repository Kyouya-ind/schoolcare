@extends('layouts.admin.main')

@section('title', 'Data Siswa')

@section('content')
    <div class="card bg-base-100 shadow">
        <div class="card-body">

            <h2 class="card-title">Data Admin</h2>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($siswas as $siswa)
                            <tr>
                                <td>
                                    {{ $loop->iteration + $siswas->firstItem() - 1 }}
                                </td>
                                <td >{{ $siswa->nama }}</td>
                                <td >{{ $siswa->user->email }}</td>
                                <td >{{ $siswa->nisn }}</td>
                                <td >{{ $siswa->kelas->nama }}</td>
                                <td >
                                    <a href="" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-error">Hapus</a>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
    </div>
@endsection
