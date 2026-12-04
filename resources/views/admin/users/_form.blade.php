@php
  $isEdit = isset($user) && $user->exists;
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="name" class="block text-sm font-medium text-brand-navy mb-1.5">
      Nama Lengkap <span class="text-rose-500">*</span>
    </label>
    <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
           class="w-full px-3.5 py-2.5 bg-white border @error('name') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
    @error('name')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="nis" class="block text-sm font-medium text-brand-navy mb-1.5">
      NIS <span class="text-rose-500">*</span>
    </label>
    <input id="nis" type="text" name="nis" value="{{ old('nis', $user->nis ?? '') }}" required
           class="w-full px-3.5 py-2.5 bg-white border @error('nis') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
    @error('nis')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="username" class="block text-sm font-medium text-brand-navy mb-1.5">
      Username <span class="text-rose-500">*</span>
    </label>
    <input id="username" type="text" name="username" value="{{ old('username', $user->username ?? '') }}" required
           class="w-full px-3.5 py-2.5 bg-white border @error('username') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
    @error('username')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="email" class="block text-sm font-medium text-brand-navy mb-1.5">
      Email <span class="text-rose-500">*</span>
    </label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
           class="w-full px-3.5 py-2.5 bg-white border @error('email') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
    @error('email')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="role" class="block text-sm font-medium text-brand-navy mb-1.5">
      Role <span class="text-rose-500">*</span>
    </label>
    <select id="role" name="role" required
            class="w-full px-3.5 py-2.5 bg-white border @error('role') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
      @foreach(['siswa' => 'Siswa', 'moderator' => 'Moderator', 'admin' => 'Admin'] as $val => $label)
        <option value="{{ $val }}" @selected(old('role', $user->role ?? 'siswa') === $val)>{{ $label }}</option>
      @endforeach
    </select>
    @error('role')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div>
    <label for="password" class="block text-sm font-medium text-brand-navy mb-1.5">
      Password @if(!$isEdit)<span class="text-rose-500">*</span>@else<span class="text-xs text-gray-400 font-normal">(opsional)</span>@endif
    </label>
    <input id="password" type="password" name="password" @if(!$isEdit) required @endif
           placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 8 karakter (huruf & angka)' }}"
           class="w-full px-3.5 py-2.5 bg-white border @error('password') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-brand-navy transition">
    @error('password')
      <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
    @enderror
  </div>
</div>
