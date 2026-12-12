<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard User
            </h2>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                    Logout
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-xl font-bold mb-2">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h3>

                    <p class="text-gray-600 mb-6">
                        Selamat datang di Sistem Informasi Barang Hilang.
                        Kamu dapat membuat laporan apabila kehilangan barang.
                    </p>

                    <div class="border rounded-lg p-5">
                        <h4 class="font-semibold text-lg mb-2">
                            Laporan Kehilangan
                        </h4>

                        <p class="text-gray-600 mb-4">
                            Kehilangan barang? Silakan isi formulir laporan
                            agar admin dapat membantu proses pencarian.
                        </p>

                        <a href="{{ route('user.laporan.create') }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                            Buat Laporan Kehilangan
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>