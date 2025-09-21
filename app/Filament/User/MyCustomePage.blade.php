<x-filament-panels::page>
    <div class="space-y-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
            📘 Logbook Mahasiswa
        </h2>

        <p class="text-gray-600 dark:text-gray-400">
            Selamat datang di halaman logbook mahasiswa.  
            Di sini kamu bisa mencatat aktivitas harian, laporan magang, atau catatan akademik.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-filament::card>
                <h3 class="font-semibold text-lg">✍️ Tambah Catatan</h3>
                <p class="text-sm text-gray-500">Buat catatan baru untuk logbook kamu.</p>
                <x-filament::button color="primary" class="mt-3">
                    Tambah
                </x-filament::button>
            </x-filament::card>

            <x-filament::card>
                <h3 class="font-semibold text-lg">📂 Lihat Logbook</h3>
                <p class="text-sm text-gray-500">Lihat daftar catatan logbook yang sudah dibuat.</p>
                <x-filament::button color="success" class="mt-3">
                    Buka
                </x-filament::button>
            </x-filament::card>
        </div>
    </div>
</x-filament-panels::page>
