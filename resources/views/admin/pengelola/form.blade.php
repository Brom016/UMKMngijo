@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Akun' : 'Tambah Akun')

@section('content')
    <h1 class="text-xl font-semibold mb-4">{{ $user->exists ? 'Edit Akun' : 'Tambah Akun' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $user->exists ? route('admin.pengelola.update', $user) : route('admin.pengelola.store') }}"
          class="max-w-xl space-y-4">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama lengkap *</label>
            <input id="name" name="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-md border-gray-300 text-base">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email *</label>
            <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-md border-gray-300 text-base">
            @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role" class="block text-sm font-medium mb-1">Role *</label>
            <select id="role" name="role" required class="w-full rounded-md border-gray-300 text-base min-h-11">
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                <option value="pengelola" @selected(old('role', $user->role) === 'pengelola')>Pengelola</option>
            </select>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium mb-1">
                Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '*' }}
            </label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="10"
                   {{ $user->exists ? '' : 'required' }} class="w-full rounded-md border-gray-300 text-base">
            <p class="text-xs text-gray-500 mt-1">Minimal 10 karakter.</p>
            @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2 pt-2">
            <button class="min-h-11 px-5 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800">Simpan</button>
            <a href="{{ route('admin.pengelola.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-md border border-gray-300 text-sm hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
