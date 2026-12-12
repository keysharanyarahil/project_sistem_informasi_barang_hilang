
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold" style="color: #52658C;">
            Buat Akun Baru
        </h2>
        <p class="mt-2 text-sm" style="color: #64748b;">
            Daftarkan akun Anda untuk menggunakan layanan
            Sistem Informasi Barang Hilang.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />

            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Alamat Email" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Konfirmasi Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Tombol Daftar -->
        <div class="mt-6">
            <button
                type="submit"
                class="w-full rounded-md px-4 py-3 font-semibold text-white transition hover:opacity-90"
                style="background-color: #52658C;"
            >
                Daftar Sekarang
            </button>
        </div>

        <div class="mt-5 text-center text-sm text-gray-600">
            Sudah punya akun?
            <a
                href="{{ route('login') }}"
                class="font-semibold hover:underline"
                style="color: #52658C;"
            >
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>
