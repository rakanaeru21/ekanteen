<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ekanteen.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nomer_hp' => '081234567890',
            'kelas' => null,
            'jurusan' => null,
            'email_verified_at' => now(),
        ]);

        // Additional Admin Users
        User::create([
            'name' => 'Warung Bu Siti',
            'email' => 'busiti@ekanteen.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nomer_hp' => '081234567891',
            'kelas' => null,
            'jurusan' => null,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Kantin Pak Budi',
            'email' => 'pakbudi@ekanteen.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nomer_hp' => '081234567892',
            'kelas' => null,
            'jurusan' => null,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Juice Corner Ibu Ani',
            'email' => 'ibuani@ekanteen.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nomer_hp' => '081234567893',
            'kelas' => null,
            'jurusan' => null,
            'email_verified_at' => now(),
        ]);

        // User/Siswa - Kelas 10
        User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi.wijaya@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '10',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'nomer_hp' => '081234567894',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Sari Indah',
            'email' => 'sari.indah@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '10',
            'jurusan' => 'Manjemen Perkantoran',
            'nomer_hp' => '081234567895',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Riko Pratama',
            'email' => 'riko.pratama@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '10',
            'jurusan' => 'Desain Komunikasi Visual 1',
            'nomer_hp' => '081234567896',
            'email_verified_at' => now(),
        ]);

        // User/Siswa - Kelas 11
        User::create([
            'name' => 'Maya Sari',
            'email' => 'maya.sari@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '11',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'nomer_hp' => '081234567897',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Doni Setiawan',
            'email' => 'doni.setiawan@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '11',
            'jurusan' => 'Desain Komunikasi Visual 2',
            'nomer_hp' => '081234567898',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Lina Marlina',
            'email' => 'lina.marlina@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '11',
            'jurusan' => 'Bisnis Retail',
            'nomer_hp' => '081234567899',
            'email_verified_at' => now(),
        ]);

        // User/Siswa - Kelas 12
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '12',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'nomer_hp' => '081234567800',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Fitri Handayani',
            'email' => 'fitri.handayani@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '12',
            'jurusan' => 'Akutansi',
            'nomer_hp' => '081234567801',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Agus Nugroho',
            'email' => 'agus.nugroho@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '12',
            'jurusan' => 'Manjemen Perkantoran',
            'nomer_hp' => '081234567802',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Nina Rahayu',
            'email' => 'nina.rahayu@student.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'kelas' => '12',
            'jurusan' => 'Desain Komunikasi Visual 1',
            'nomer_hp' => '081234567803',
            'email_verified_at' => now(),
        ]);
    }
}
