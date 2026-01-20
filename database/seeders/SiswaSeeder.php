<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{

    public function run(): void
    {
        $kelas = Kelas::create([
            'nama' => 'XII RPL 1',
            'tingkatan' => 'X',
            'jurusan' => 'RPL',
        ]);

        $nis ='123';
        $user = User::create([
            'username' => $nis,
            'email' => 'febri@gmail.com',
            'password' => Hash::make($nis),
            'role' => 'siswa',
        ]);

        $siswa = Siswa::create([
            'user_id' => $user->user_id,
            'kelas_id' => $kelas->kelas_id,
            'nisn' => $nis,
            'nama' => 'febriansyah',
        ]);
    }
}
