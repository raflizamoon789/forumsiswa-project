<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    private const PARAGRAPHS = [
        'Ada yang sudah coba bikin project Laravel 11 pakai Tailwind? Aku lagi nyoba bikin fitur login dan ternyata lumayan seru kalau sudah paham alur routing dan controller-nya.',
        'Besok ada jadwal latihan futsal sepulang sekolah jam 15.30 di lapangan utama. Jangan lupa bawa sepatu olahraga sama minum masing-masing ya, soalnya minggu depan ada sparing lawan kelas sebelah.',
        'Menurut kalian aplikasi desain grafis yang paling ringan buat laptop spek pas-pasan apa ya? Lagi butuh buat ngerjain tugas poster lomba bulan depan nih.',
        'Tips buat teman-teman yang lagi belajar ngoding: jangan cuma nonton tutorial, tapi langsung ketik ulang dan coba modifikasi kodenya. Kalau ketemu error, biasakan baca pesan error-nya pelan-pelan.',
        'Minggu ini ekskul musik bakal ngadain sesi jamming bareng di ruang seni. Buat yang bisa main gitar, bass, drum, atau vokal silakan merapat biar makin ramai.',
        'Ada rekomendasi buku bacaan atau cerpen Indonesia yang seru buat dibaca pas jam istirahat? Lagi pengen nambah referensi buat tugas menulis kreatif.',
        'Info buat semua siswa kelas XI: pengumpulan tugas proyek akhir diperpanjang sampai hari Jumat minggu depan. Pastikan semua anggota kelompok sudah cek ulang dokumentasinya sebelum dikumpulkan.',
        'Lagi ramai banget turnamen e-sports antar kelas nih. Tim kelas kita butuh satu pemain lagi buat posisi roamer, ada yang berminat gabung latihan malam ini?',
        'Kemarin sempat nyobain eksperimen sensor suhu pakai Arduino di lab komputer. Ternyata gampang-gampang susah waktu kalibrasi datanya biar tampil rapi di monitor.',
        'Semangat buat yang lagi persiapan ujian praktik minggu ini! Jangan lupa istirahat yang cukup dan cicil materinya dari sekarang biar nggak keteteran pas hari-H.',
        'Ada yang tahu cara mengatasi CORS error waktu nyambungin frontend ke API lokal? Sudah coba beberapa pengaturan tapi masih muncul peringatan di console browser.',
        'Kalau ada ide kegiatan seru buat acara pentas seni semester ini, boleh banget tulis di kolom komentar ya. Siapa tahu bisa diusulkan ke pengurus OSIS.',
    ];

    public function definition(): array
    {
        $created = fake()->dateTimeBetween('-30 days', 'now');
        $count = rand(1, 2);
        $picked = fake()->randomElements(self::PARAGRAPHS, $count);

        return [
            'user_id'      => \App\Models\User::factory(),
            'community_id' => \App\Models\Community::factory(),
            'content'      => implode("\n\n", $picked),
            'created_at'   => $created,
            'updated_at'   => $created,
        ];
    }
}
