@extends('layouts.admin.main')

@section('title', 'Data Kelas')

@section('content')
    <div class="card bg-base-100 shadow">
        <div class="card-body">

            <h2 class="card-title">Data Admin</h2>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    {{ $loop->iteration + $users->firstItem() - 1 }}
                                </td>
                                <td>{{ $user->username }}</td>
                                <td >{{ $user->email }}</td>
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
