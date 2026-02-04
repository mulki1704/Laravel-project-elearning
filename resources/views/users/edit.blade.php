@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Ubah data user')

@section('content')
    <div class="max-w-2xl">
        <div class="card">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        @if ($user->role_id == 'admin')
                            <input type="hidden" name="role_id" value="admin">
                            <div class="input-field bg-gray-100 cursor-not-allowed">
                                Admin (Tidak dapat diubah)
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Role admin bersifat permanen dan tidak dapat diubah.</p>
                        @else
                            <select name="role_id" required class="input-field">
                                <option value="student" {{ $user->role_id == 'student' ? 'selected' : '' }}>Mahasiswa
                                </option>
                                <option value="instructor" {{ $user->role_id == 'instructor' ? 'selected' : '' }}>Dosen
                                </option>
                            </select>
                        @endif
                        @error('role_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                            class="input-field">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="input-field">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" class="input-field"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter. Kosongkan jika tidak ingin mengubah
                            password.</p>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="btn-primary">
                            Update
                        </button>
                        <a href="{{ route('users.index') }}" class="btn-secondary">
                            Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
