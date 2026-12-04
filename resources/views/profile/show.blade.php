@extends('layouts.app')

@section('title', 'Profil Saya - ForumSiswa')

@section('content')
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      <!-- Info Profil -->
      <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center justify-between flex-wrap gap-4 pb-4 border-b border-gray-100">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-brand-navy text-white font-bold text-xl flex items-center justify-center uppercase">
              {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
              <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
              <p class="text-sm text-gray-500">{{ '@' . $user->username }}</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <x-level-badge :level="$user->level" :points="$user->points" />
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 capitalize">
              {{ $user->role }}
            </span>
          </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div>
            <dt class="text-xs font-medium text-gray-400 uppercase">Nomor Induk Siswa (NIS)</dt>
            <dd class="text-gray-900 font-semibold mt-0.5">{{ $user->nis }}</dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-gray-400 uppercase">Email</dt>
            <dd class="text-gray-900 font-semibold mt-0.5">{{ $user->email }}</dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-gray-400 uppercase">Username</dt>
            <dd class="text-gray-900 font-semibold mt-0.5">{{ '@' . $user->username }}</dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-gray-400 uppercase">Peran Akun</dt>
            <dd class="text-gray-900 font-semibold mt-0.5 capitalize">{{ $user->role }}</dd>
          </div>
        </dl>

        <div class="pt-3 border-t border-gray-100 flex items-center justify-end">
          <a href="{{ route('password.edit') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-navy hover:underline">
            <span>🔒 Ubah Password</span>
          </a>
        </div>
      </div>

      <!-- XP Card -->
      <div>
        <x-xp-card :user="$user" />
      </div>
    </div>

    <!-- Riwayat Poin -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-900">Riwayat Poin</h2>
        <p class="text-xs text-gray-500">Catatan perubahan XP dari aktivitas Anda di ForumSiswa.</p>
      </div>

      @if($pointLogs->isEmpty())
        <div class="p-10 text-center text-sm text-gray-500">
          Belum ada riwayat poin. Mulai buat diskusi atau komentar untuk mendapatkan XP!
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
              <tr>
                <th class="px-6 py-3">Aktivitas</th>
                <th class="px-6 py-3">Poin</th>
                <th class="px-6 py-3">Waktu</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @foreach($pointLogs as $log)
                @php
                  $label = match($log->action) {
                      'post_created'           => 'Membuat post',
                      'comment_created'        => 'Menulis komentar',
                      'like_received'          => 'Post disukai',
                      'like_revoked'           => 'Like post dibatalkan',
                      'comment_like_received'  => 'Komentar disukai',
                      'comment_like_revoked'   => 'Like komentar dibatalkan',
                      'post_likes_clawback'    => 'Poin like post ditarik',
                      'post_taken_down'        => 'Post diturunkan moderator',
                      'comment_likes_clawback' => 'Poin like komentar ditarik',
                      'comment_taken_down'     => 'Komentar diturunkan moderator',
                      default                  => $log->action,
                  };
                @endphp
                <tr class="hover:bg-gray-50 transition">
                  <td class="px-6 py-3.5 text-gray-800 font-medium">{{ $label }}</td>
                  <td class="px-6 py-3.5 font-bold {{ $log->points >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $log->points >= 0 ? '+' . $log->points : $log->points }} XP
                  </td>
                  <td class="px-6 py-3.5 text-gray-500 text-xs">
                    {{ $log->created_at?->format('d M Y, H:i') ?? '-' }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>

    @if($pointLogs->hasPages())
      <div>
        {{ $pointLogs->links() }}
      </div>
    @endif
  </div>
@endsection
