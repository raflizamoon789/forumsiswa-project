<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom khusus ke tabel `users` bawaan Laravel.
    // Jalankan migration ini SETELAH migration bawaan create_users_table.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nis', 20)->unique()->after('id');
            $table->string('username', 20)->unique()->after('nis');
            $table->enum('role', ['siswa', 'moderator', 'admin'])->default('siswa')->after('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nis', 'username', 'role']);
        });
    }
};
