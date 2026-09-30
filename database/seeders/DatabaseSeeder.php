<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin & Moderator
        $admin = User::firstOrCreate(
            ['username' => 'admin_sekolah'],
            [
                'name' => 'Administrator Sekolah',
                'nis' => '00000001',
                'email' => 'admin@forumsiswa.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        $moderator = User::firstOrCreate(
            ['username' => 'moderator_osis'],
            [
                'name' => 'Guru Pembina & Moderator',
                'nis' => '00000002',
                'email' => 'moderator@forumsiswa.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'moderator',
            ]
        );

        // 2. Siswa Users (including Rafli_King from mockup)
        $rafli = User::firstOrCreate(
            ['username' => 'Rafli_King'],
            [
                'name' => 'Rafli Halomoan',
                'nis' => '12209001',
                'email' => 'rafli@wikrama.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'siswa',
            ]
        );

        $joni = User::firstOrCreate(
            ['username' => 'Joni_Koding'],
            [
                'name' => 'Joni Pratama',
                'nis' => '12209002',
                'email' => 'joni@wikrama.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'siswa',
            ]
        );

        $dinda = User::firstOrCreate(
            ['username' => 'Dinda_Sains'],
            [
                'name' => 'Dinda Putri',
                'nis' => '12209003',
                'email' => 'dinda@wikrama.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'siswa',
            ]
        );

        $arga = User::firstOrCreate(
            ['username' => 'Arga_Esports'],
            [
                'name' => 'Arga Bagaskara',
                'nis' => '12209004',
                'email' => 'arga@wikrama.sch.id',
                'password' => bcrypt('password123'),
                'role' => 'siswa',
            ]
        );

        // 3. Communities
        $communitiesData = [
            ['name' => 'Teknologi', 'icon' => '💻', 'description' => 'Diskusi seputar coding, web development, dan inovasi IT.'],
            ['name' => 'Gaming', 'icon' => '🎮', 'description' => 'Komunitas mabar game, esports sekolah, dan turnamen.'],
            ['name' => 'Musik', 'icon' => '🎸', 'description' => 'Bagi karya lagu, instrumen musik, dan band sekolah.'],
            ['name' => 'Film & Series', 'icon' => '🎬', 'description' => 'Review film bioskop, series, dan karya video kreatif.'],
            ['name' => 'Kuliner', 'icon' => '🍜', 'description' => 'Rekomendasi jajanan kantin dan resep masakan siswa.'],
            ['name' => 'Info Sekolah', 'icon' => '📢', 'description' => 'Pengumuman resmi OSIS, perlombaan, dan jadwal sekolah.'],
            ['name' => 'Olahraga', 'icon' => '⚽', 'description' => 'Info futsal, basket, badminton, dan kebugaran jasmani.'],
        ];

        $communities = [];
        foreach ($communitiesData as $c) {
            $communities[$c['name']] = \App\Models\Community::firstOrCreate(
                ['name' => $c['name']],
                ['icon' => $c['icon'], 'description' => $c['description']]
            );
        }

        // 4. Attach memberships for Rafli
        $rafli->communities()->syncWithoutDetaching([
            $communities['Teknologi']->id,
            $communities['Gaming']->id,
            $communities['Musik']->id,
            $communities['Film & Series']->id,
            $communities['Kuliner']->id,
        ]);

        // Attach other users to communities
        $joni->communities()->syncWithoutDetaching([$communities['Teknologi']->id]);
        $dinda->communities()->syncWithoutDetaching([$communities['Info Sekolah']->id, $communities['Teknologi']->id]);
        $arga->communities()->syncWithoutDetaching([$communities['Gaming']->id]);

        // 5. Seed Posts matching mockup
        $p1 = \App\Models\Post::firstOrCreate(
            ['content' => "Ada yang pernah coba Laravel 11? Gimana performanya untuk project ujian akhir sekolah?\nHalo teman-teman RPL! Minggu depan tim kami mulai kerjain tugas akhir web e-learning sekolah. Mau tanya perbandingan Laravel 11 dibanding Laravel 10 kemarin, apakah struktur foldernya yang lebih ringkas bikin setup API authentication jauh lebih cepat? Any tips & trick?"],
            [
                'user_id' => $joni->id,
                'community_id' => $communities['Teknologi']->id,
                'created_at' => now()->subHours(2),
            ]
        );

        $p2 = \App\Models\Post::firstOrCreate(
            ['content' => "Pendaftaran Olimpiade Sains & Karya Ilmiah Remaja Tingkat Nasional 2026 Dibuka!\nBagi teman-teman yang tertarik mengirimkan karya di bidang Fisika Terapan, Robotika, atau Bioteknologi, laboratorium sekolah menyediakan sesi bimbingan setiap hari Selasa dan Kamis sore bersama guru pembina. Silakan isi form pendaftaran internal di mading daring sekolah ya!"],
            [
                'user_id' => $dinda->id,
                'community_id' => $communities['Info Sekolah']->id,
                'created_at' => now()->subHours(4),
            ]
        );

        $p3 = \App\Models\Post::firstOrCreate(
            ['content' => "Open Recruitment Tim Mobile Legends Sekolah untuk Turnamen Antar-SMA Bulan Depan!\nDicari 2 role: Roamer dan Midlaner aktif tier minimal Mythic Immortal. Trial scrimmage bakal diadain Sabtu ini jam 19.30 WIB di Discord resmi ForumSiswa. Yang minat silakan reply thread ini atau DM akun saya ya! Let's bring trophy home 🏆"],
            [
                'user_id' => $arga->id,
                'community_id' => $communities['Gaming']->id,
                'created_at' => now()->subHours(6),
            ]
        );

        // Seed some likes
        $p1->likes()->firstOrCreate(['user_id' => $rafli->id]);
        $p1->likes()->firstOrCreate(['user_id' => $dinda->id]);
        $p2->likes()->firstOrCreate(['user_id' => $rafli->id]);
        $p3->likes()->firstOrCreate(['user_id' => $joni->id]);
    }
}
