<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Administrator', 'nis' => '0000000001',
            'username' => 'admin', 'email' => 'admin@forumsiswa.test',
        ]);

        User::factory()->moderator()->create([
            'name' => 'Moderator Satu', 'nis' => '0000000002',
            'username' => 'mod1', 'email' => 'mod1@forumsiswa.test',
        ]);
        User::factory()->moderator()->create([
            'name' => 'Moderator Dua', 'nis' => '0000000003',
            'username' => 'mod2', 'email' => 'mod2@forumsiswa.test',
        ]);

        User::factory()->create([
            'name' => 'Siswa Demo', 'nis' => '2024001',
            'username' => 'siswa', 'email' => 'siswa@forumsiswa.test',
        ]);

        User::factory()->count(30)->create();
    }
}
