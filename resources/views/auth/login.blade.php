<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Lapor Pak Kades</title>
    
    <!-- Memuat CSS dari Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Google: Inter untuk kesan modern & bersih -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 h-screen w-full flex overflow-hidden">

    <!-- BAGIAN KIRI: Form Login -->
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center bg-white shadow-xl z-10 p-8 sm:p-12">
        
        <div class="w-full max-w-md space-y-8">
            <!-- Header -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center justify-center lg:justify-start gap-3 mb-2">
                    <!-- Icon Desa Sederhana (SVG) -->
                    <div class="bg-emerald-100 p-2 rounded-lg text-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building-2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                    </div>
                    <span class="text-xl font-bold text-gray-800 tracking-tight">Lapor Pak Kades</span>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900">Selamat Datang</h2>
                <p class="mt-2 text-sm text-gray-500">Silakan masuk untuk mengelola laporan warga.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
                @csrf 
                
                <!-- Email Input -->
                <div class="space-y-1">
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <div class="relative">
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors bg-gray-50 focus:bg-white outline-none"
                            placeholder="admin@desa.com">
                    </div>
                    <!-- Error Message (Laravel) -->
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="space-y-1">
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors bg-gray-50 focus:bg-white outline-none"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox" 
                            class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded cursor-pointer">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-600 cursor-pointer">
                            Ingat saya
                        </label>
                    </div>

                    <div class="text-sm">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-medium text-emerald-600 hover:text-emerald-500 transition-colors">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" 
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-emerald-700 hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        Masuk Dashboard
                    </button>
                </div>
            </form>

            <!-- Footer Link -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-500">
                    Bukan Admin? 
                    <a href="{{ route('home') }}" class="font-medium text-emerald-600 hover:text-emerald-500 transition-colors">
                        Kembali ke Halaman Utama
                    </a>
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-medium text-emerald-600 hover:text-emerald-500 transition-colors">
                        Daftar sebagai Warga
                    </a>
                </p>
            </div>
        </div>
        
        <!-- Copyright Footer -->
        <div class="absolute bottom-6 w-full text-center lg:text-left lg:pl-12">
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Pemerintah Desa. All rights reserved.</p>
        </div>
    </div>

    <!-- BAGIAN KANAN: Gambar Ilustrasi -->
    <div class="hidden lg:block relative w-1/2 bg-gray-900">
        <!-- Gambar Latar Belakang (Pemandangan Desa/Sawah) -->
        <img class="absolute inset-0 w-full h-full object-cover opacity-80" 
             src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=2832&auto=format&fit=crop" 
             alt="Pemandangan Desa">
        
        <!-- Overlay Gradient supaya teks terbaca -->
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 to-transparent"></div>

        <!-- Teks Quote / Sambutan -->
        <div class="absolute bottom-0 left-0 p-16 text-white z-10">
            <blockquote class="space-y-2">
                <p class="text-lg font-light italic opacity-90">
                    "Transparansi dan kecepatan pelayanan adalah kunci kemajuan desa kita."
                </p>
                <footer class="text-sm font-semibold text-emerald-200">
                    — Sistem Informasi Desa
                </footer>
            </blockquote>
        </div>
    </div>

</body>
</html>
