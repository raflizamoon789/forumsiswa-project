@extends('layouts.guest')

@section('title', '403 - Akses Ditolak')

@section('content')
  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 shadow-sm p-8 text-center space-y-4">
      <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-2xl font-bold">
        403
      </div>
      <h1 class="text-xl font-bold text-gray-900">Akses Ditolak</h1>
      <p class="text-sm text-gray-600">
        Maaf, Anda tidak memiliki izin untuk melakukan tindakan atau mengakses halaman ini.
      </p>
      <div class="pt-2">
        <a href="{{ auth()->check() ? route(auth()->user()->homeRoute()) : route('home') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-brand-navy hover:bg-brand-navyDark text-white text-sm font-semibold transition">
          Kembali ke Beranda
        </a>
      </div>
    </div>
  </div>
@endsection
