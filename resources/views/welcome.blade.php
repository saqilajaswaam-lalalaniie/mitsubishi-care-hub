<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitsubishi Care Hub - PT Sun Star Prima Motor Tajur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-black text-white font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-red-600 selection:text-white relative overflow-x-hidden">

    <!-- BACKGROUND FOTO DILER -->
    <div class="absolute inset-0 z-0 h-full w-full bg-top bg-no-repeat opacity-80" 
         style="background-image: url('{{ asset('images/Mitsubishi-Bogor-Tajur.jpg') }}'); background-size: cover;">
    </div>
    
    <!-- Overlay gradasi hitam tipis supaya teks tetap jelas terbaca -->
    <div class="absolute inset-0 z-0 h-full w-full bg-gradient-to-b from-black/70 via-black/40 to-black/70"></div>

    <!-- Navbar Atas -->
    <header class="bg-black/80 backdrop-blur-md border-b border-red-600/40 px-6 py-4 flex justify-between items-center sticky top-0 z-40 shadow-lg">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/lg.png') }}" alt="Logo" class="h-8 w-auto object-contain">
            <span class="font-bold tracking-wide text-base sm:text-lg text-white">PT Sun Star Prima Motor</span>
        </div>
        <div class="flex items-center gap-3">
            <!-- Tombol Pindah ke Halaman Login -->
            <a href="{{ route('login') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition shadow-md flex items-center gap-2">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </a>
            <!-- Tombol Pindah ke Halaman Register -->
            <a href="{{ route('register') }}" class="bg-gray-900/80 hover:bg-gray-800 border border-gray-800 text-gray-300 hover:text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition hidden sm:inline-flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i> Daftar
            </a>
        </div>
    </header>

    <!-- Konten Utama Halaman Depan -->
    <main class="flex-1 flex flex-col items-center justify-center text-center px-4 py-16 relative z-10">
        <div class="max-w-3xl space-y-6">
            <span class="bg-red-600/30 border border-red-600/60 text-red-300 text-xs px-3 py-1 rounded-full uppercase tracking-widest font-bold backdrop-blur-md shadow-lg">
                Dealer Resmi Mitsubishi Tajur Bogor
            </span>
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white drop-shadow-lg">
                Sistem Layanan Servis & Garasi Digital Kendaraan
            </h1>
            <p class="text-gray-200 text-sm sm:text-base max-w-xl mx-auto drop-shadow-md font-medium">
                Kelola jadwal booking servis, riwayat perbaikan, katalog suku cadang, dan diskusi forum kendaraan Anda dengan mudah dan cepat.
            </p>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black/90 border-t border-gray-900 text-center py-4 text-xs text-gray-500 relative z-10">
        &copy; 2026 PT Sun Star Prima Motor Tajur. All rights reserved.
    </footer>

</body>
</html>