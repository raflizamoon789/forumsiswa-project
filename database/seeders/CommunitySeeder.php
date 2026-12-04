<?php

namespace Database\Seeders;

use App\Models\Community;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Programming & Coding', 'Diskusi seputar pemrograman, web, dan aplikasi.', '💻'],
            ['Desain Grafis', 'Berbagi karya, tips, dan tutorial desain.', '🎨'],
            ['Olahraga', 'Futsal, basket, voli, dan kegiatan olahraga sekolah.', '⚽'],
            ['Musik & Band', 'Cover lagu, jamming, dan info panggung sekolah.', '🎵'],
            ['Gaming', 'Mobile legends, esports, dan review game.', '🎮'],
            ['Sains & Teknologi', 'Eksperimen, robotik, dan berita teknologi terbaru.', '🔬'],
            ['Sastra & Menulis', 'Puisi, cerpen, dan karya tulis siswa.', '📚'],
            ['Info Sekolah', 'Pengumuman, jadwal, dan kegiatan lintas jurusan.', '🏫'],
        ];

        foreach ($items as [$name, $description, $icon]) {
            Community::create(compact('name', 'description', 'icon'));
        }
    }
}
