<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    private const COMMENTS = [
        'Setuju banget sama pendapatnya, ini memang sering kejadian di sekolah.',
        'Makasih infonya! Sangat membantu buat persiapan tugas minggu depan.',
        'Aku ikut gabung ya, nanti kabari lagi jam kumpulnya lewat grup.',
        'Keren banget idenya, semoga bisa segera direalisasikan bareng-bareng.',
        'Boleh share tutorial atau referensinya nggak? Aku juga lagi belajar soal ini.',
        'Semangat terus ngerjainnya, kalau butuh bantuan bilang aja!',
        'Wah baru tahu soal ini, untung sempat baca postingannya.',
        'Menurutku lebih enak pakai cara yang paling simpel dulu biar nggak bingung.',
        'Mantap, ditunggu update selanjutnya ya!',
        'Izin simpan postingannya ya, berguna banget buat bahan belajar.',
    ];

    public function definition(): array
    {
        $created = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'post_id'    => \App\Models\Post::factory(),
            'user_id'    => \App\Models\User::factory(),
            'content'    => fake()->randomElement(self::COMMENTS),
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
