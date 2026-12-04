@extends('layouts.app')

@section('title', 'Ubah User ' . $user->name . ' - ForumSiswa')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    <div class="mb-6">
      <nav class="flex items-center gap-2 text-xs font-medium text-gray-500 mb-2">
        <a href="{{ route('posts.index') }}" class="hover:text-brand-navy">Beranda</a>
        <span>&rsaquo;</span>
        <a href="{{ route('admin.users.index') }}" class="hover:text-brand-navy">Kelola User</a>
        <span>&rsaquo;</span>
        <span class="text-brand-navy font-bold">Ubah {{ $user->name }}</span>
      </nav>
      <h1 class="text-2xl font-bold text-brand-navy">Ubah Data Pengguna</h1>
      <p class="text-sm text-gray-600 mt-1">Perbarui profil, role, atau kata sandi untuk akun {{ $user->name }}.</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
      <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        @include('admin.users._form', ['user' => $user])

        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
          <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition">
            Batal
          </a>
          <button type="submit" class="px-6 py-2.5 text-sm font-bold bg-yellow-500 hover:bg-yellow-600 text-brand-navy rounded-lg shadow-sm transition">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
