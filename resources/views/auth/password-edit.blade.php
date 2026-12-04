@extends('layouts.app')

@section('title', 'Ubah Password - ForumSiswa')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="mb-6">
    <nav class="flex items-center gap-2 text-xs font-medium text-gray-500 mb-2">
      <a href="{{ route('posts.index') }}" class="hover:text-brand-navy">Beranda</a>
      <span>&rsaquo;</span>
      <span class="text-brand-navy font-bold">Ubah Password</span>
    </nav>
    <h1 class="text-2xl font-bold text-brand-navy">Ubah Password</h1>
    <p class="text-sm text-gray-600 mt-1">Perbarui kata sandi akun Anda secara berkala untuk menjaga keamanan.</p>
  </div>

  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
      @csrf
      @method('PUT')

      <div>
        <label for="current_password" class="block text-sm font-medium text-brand-navy mb-1.5">
          Password saat ini <span class="text-rose-500">*</span>
        </label>
        <input id="current_password" type="password" name="current_password" required
               class="w-full text-sm bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">
        @error('current_password')
          <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-brand-navy mb-1.5">
          Password baru <span class="text-rose-500">*</span>
        </label>
        <input id="password" type="password" name="password" required
               class="w-full text-sm bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">
        @error('password')
          <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="password_confirmation" class="block text-sm font-medium text-brand-navy mb-1.5">
          Konfirmasi password baru <span class="text-rose-500">*</span>
        </label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
               class="w-full text-sm bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2.5 text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">
      </div>

      <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
        <a href="{{ route('posts.index') }}" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition">
          Batal
        </a>
        <button type="submit" class="px-5 py-2 text-sm font-bold bg-brand-navy hover:bg-brand-navyDark text-white rounded-lg shadow-sm transition">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
