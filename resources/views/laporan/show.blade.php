<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Laporan
                </h2>
            </div>
            <a href="{{ route('laporan.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Detail Laporan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <!-- Header -->
                    <div class="mb-6">
                        <div class="flex justify-between items-start mb-4">
                            <h1 class="text-2xl font-bold text-gray-900">{{ $laporan->judul }}</h1>
                            <span class="px-4 py-2 text-sm font-semibold rounded-full
                                @if($laporan->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($laporan->status === 'proses') bg-blue-100 text-blue-800
                                @elseif($laporan->status === 'selesai') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($laporan->status) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $laporan->user->name }}
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $laporan->lokasi }}
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $laporan->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>

                    <!-- Foto -->
                    @if($laporan->foto)
                        <div class="mb-6">
                            <img src="{{ Storage::url($laporan->foto) }}" alt="{{ $laporan->judul }}" 
                                class="w-full max-h-96 object-cover rounded-lg">
                        </div>
                    @endif

                    <!-- Isi Laporan -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-2">Detail Laporan:</h3>
                        <p class="text-gray-700 whitespace-pre-line">{{ $laporan->isi }}</p>
                    </div>

                    <!-- Actions (hanya untuk pemilik) -->
                    @if($laporan->user_id === auth()->id() && $laporan->status === 'pending')
                        <div class="border-t pt-4">
                            <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" 
                                onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center gap-1 text-red-600 hover:text-red-800 text-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus Laporan
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tanggapan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <h3 class="font-semibold text-lg text-gray-900">
                            Tanggapan ({{ $laporan->tanggapan->count() }})
                        </h3>
                    </div>

                    @if($laporan->tanggapan->isEmpty())
                        <p class="text-gray-500 text-center py-8">
                            Belum ada tanggapan dari admin.
                        </p>
                    @else
                        <div class="space-y-4">
                            @foreach($laporan->tanggapan as $tanggapan)
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-green-900 flex items-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ $tanggapan->user->name }}
                                            </span>
                                            <span class="text-xs text-green-600">(Admin)</span>
                                        </div>
                                        <span class="text-xs text-green-600">
                                            {{ $tanggapan->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-700 whitespace-pre-line">{{ $tanggapan->isi_tanggapan }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
