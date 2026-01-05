<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Buat Laporan Baru
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Judul -->
                        <div class="mb-4">
                            <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Laporan <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="judul" id="judul" 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                placeholder="Contoh: Jalan Berlubang di RT 05"
                                value="{{ old('judul') }}" required>
                            @error('judul')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div class="mb-4">
                            <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                                Lokasi Kejadian <span class="text-red-600">*</span>
                            </label>
                            <input type="text" name="lokasi" id="lokasi" 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                placeholder="Contoh: Jl. Raya Desa RT 05 RW 02"
                                value="{{ old('lokasi') }}" required>
                            @error('lokasi')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Isi Laporan -->
                        <div class="mb-4">
                            <label for="isi" class="block text-sm font-medium text-gray-700 mb-2">
                                Detail Laporan <span class="text-red-600">*</span>
                            </label>
                            <textarea name="isi" id="isi" rows="6" 
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                placeholder="Jelaskan secara detail masalah yang ingin Anda laporkan..." 
                                required>{{ old('isi') }}</textarea>
                            @error('isi')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Foto -->
                        <div class="mb-6">
                            <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Bukti (Opsional)
                            </label>
                            <input type="file" name="foto" id="foto" accept="image/*"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 2MB.</p>
                            @error('foto')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-3">
                            <a href="{{ route('laporan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                                Batal
                            </a>
                            <button type="submit" class="flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tips Box -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-2">💡 Tips Membuat Laporan:</h3>
                <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                    <li>Gunakan judul yang jelas dan spesifik</li>
                    <li>Sertakan lokasi yang lengkap agar mudah ditindaklanjuti</li>
                    <li>Lampirkan foto sebagai bukti pendukung</li>
                    <li>Jelaskan kronologi dengan detail</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
