<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ═══ ADMIN ACCOUNT ═══
        User::updateOrCreate(
            ['email' => 'admin@qursiku.com'],
            [
                'name'     => 'Admin Qursiku',
                'email'    => 'admin@qursiku.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'phone'    => '08123456789',
            ]
        );

        // ═══ USER DEMO ═══
        User::updateOrCreate(
            ['email' => 'user@qursiku.com'],
            [
                'name'     => 'Pengguna Demo',
                'email'    => 'user@qursiku.com',
                'password' => Hash::make('user123'),
                'role'     => 'user',
                'phone'    => '08987654321',
            ]
        );

        // ═══ DATA FILM ═══
        $films = [
            [
                'title'          => 'Rangga & Cinta',
                'genre'          => 'Drama, Romance',
                'duration'       => '129 menit',
                'rating'         => '13+',
                'score'          => 8.2,
                'synopsis'       => 'Rangga dan Cinta mengisahkan tentang Cinta, siswi populer yang hidupnya berubah setelah kalah lomba puisi dari Rangga, siswa pendiam dan misterius.',
                'poster_url'     => null,
                'is_now_showing' => true,
                'release_date'   => '2024-12-15',
            ],
            [
                'title'          => 'Ancika: Dia Yang Bersamaku',
                'genre'          => 'Drama, Romance',
                'duration'       => '115 menit',
                'rating'         => 'SU',
                'score'          => 7.8,
                'synopsis'       => 'Kisah cinta antara Dilan dan Ancika di era 1995. Dua jiwa berbeda bertemu dalam satu ikatan yang menggetarkan.',
                'poster_url'     => null,
                'is_now_showing' => true,
                'release_date'   => '2024-11-20',
            ],
            [
                'title'          => 'Agak Laen',
                'genre'          => 'Comedy, Horror',
                'duration'       => '120 menit',
                'rating'         => '13+',
                'score'          => 8.0,
                'synopsis'       => 'Empat sahabat yang bekerja di rumah hantu terjebak masalah besar setelah seorang pengunjung meninggal di wahana mereka.',
                'poster_url'     => null,
                'is_now_showing' => true,
                'release_date'   => '2024-10-10',
            ],
            [
                'title'          => 'KKN di Desa Penari 2',
                'genre'          => 'Horror, Thriller',
                'duration'       => '110 menit',
                'rating'         => '17+',
                'score'          => 7.5,
                'synopsis'       => 'Lanjutan kisah horor dari KKN di Desa Penari. Kali ini lebih gelap dan mencekam.',
                'poster_url'     => null,
                'is_now_showing' => false,
                'release_date'   => '2025-03-01',
            ],
            [
                'title'          => 'Miracle in Cell No. 7',
                'genre'          => 'Drama, Keluarga',
                'duration'       => '127 menit',
                'rating'         => 'SU',
                'score'          => 8.5,
                'synopsis'       => 'Seorang ayah dengan keterbelakangan mental dituduh membunuh anak pejabat. Di penjara, narapidana lain membantunya bersama putrinya.',
                'poster_url'     => null,
                'is_now_showing' => false,
                'release_date'   => '2025-02-14',
            ],
            [
                'title'          => 'Pengepungan di Bukit Duri',
                'genre'          => 'Action, Drama',
                'duration'       => '142 menit',
                'rating'         => '17+',
                'score'          => 7.9,
                'synopsis'       => 'Kisah aksi perjuangan keras warga di tengah konflik perkotaan yang mengancam eksistensi mereka.',
                'poster_url'     => null,
                'is_now_showing' => false,
                'release_date'   => '2025-04-05',
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(['title' => $film['title']], $film);
        }

        $this->command->info('✅ Seeder selesai!');
        $this->command->info('👤 Admin : admin@qursiku.com / admin123');
        $this->command->info('👤 User  : user@qursiku.com  / user123');
    }
}
