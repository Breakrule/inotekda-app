<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Pengguna: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('users.update', $user) }}" x-data="{ role: '{{ old('role', $user->role) }}' }">
                        @csrf
                        @method('PATCH')

                        <!-- Nama Pengguna -->
                        <div>
                            <x-input-label for="name" value="Nama" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Alamat Email -->
                        <div class="mt-4">
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Peran (Role) -->
                        <div class="mt-4">
                            <x-input-label for="role" value="Peran" />
                            <select name="role" id="role" x-model="role" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="user" @if(old('role', $user->role) == 'user') selected @endif>User</option>
                                <option value="super-admin" @if(old('role', $user->role) == 'super-admin') selected @endif>Super Admin</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <!-- OPD (Hanya muncul jika rolenya 'user') -->
                        <div class="mt-4" x-show="role === 'user'" x-transition>
                            <x-input-label for="nama_opd" value="OPD" />
                            <select name="nama_opd" id="nama_opd" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih OPD --</option>
                                @foreach(config('inotekda.opds') as $opd)
                                    <option value="{{ $opd }}" {{ old('nama_opd', $user->nama_opd) == $opd ? 'selected' : '' }}>{{ $opd }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('nama_opd')" class="mt-2" />
                        </div>

                        <!-- Kata Sandi -->
                        <div class="mt-4">
                            <x-input-label for="password" value="Kata Sandi Baru" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" />
                            <p class="text-xs mt-1 text-gray-500 dark:text-gray-400">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Konfirmasi Kata Sandi -->
                        <div class="mt-4">
                            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('users.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                                Batal
                            </a>
                            <x-primary-button class="ms-4">
                                Update Pengguna
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>