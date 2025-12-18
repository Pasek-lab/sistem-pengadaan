<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh membuat satu user
        User::create([
            'username' => 'admin.pegawai',
            'name' => 'I Made Pegawai',
            'email' => 'pegawai@undiksha.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // password default adalah 'password'
            'remember_token' => Str::random(10),
            'category' => 'pegawai',
            'identitas' => '199001012020121001', // Contoh NIP untuk pegawai
            'last_login' => null,
            'is_login' => false,
            'status' => true,
        ]);

        // Anda bisa menambahkan user lain di sini jika perlu
        User::create([
            'username' => 'Pasek Bayu',
            'name' => 'I Komang Pasek Bayu Atmaja',
            'email' => 'pasek.bayu@student.undiksha.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('pasek1234'),
            'remember_token' => Str::random(10),
            'category' => 'mahasiswa',
            'identitas' => '2215101023', // Contoh NIP untuk dosen
            'status' => true,
        ]);

        User::create([
            'username' => 'Anggita',
            'name' => 'N.K Anggita Cahya Juliantini',
            'email' => 'anggita.cahya@student.undiksha.ac.id',
            'email_verified_at' => now(),
            'password' => Hash::make('anggita1234'),
            'remember_token' => Str::random(10),
            'category' => 'mahasiswa',
            'identitas' => 'isi sendiri', // Contoh NIM untuk mahasiswa
            'status' => true,
        ]);
    }
}
