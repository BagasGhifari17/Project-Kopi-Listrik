<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Kopi Listrik - @yield('title', 'Beranda')</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Poppins -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100..900&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F7F7F7;
        }
        .header-bg { background-color: #EE2737; }
        .footer-bg { background-color: #000000; }
    </style>
</head>
<body class="antialiased">

<!-- ================= HEADER ================= -->
<header class="sticky top-0 z-50 header-bg shadow-md">
    <nav class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-24">
            
            <!-- Logo Kiri -->
            <a href="{{ route('home') }}" class="flex items-center">
                <img class="h-28 w-auto transition hover:scale-105"
                     src="{{ asset('assets/images/logo.png') }}"
                     alt="Logo Kopi Listrik"
                     onerror="this.onerror=null;this.src='https://placehold.co/200x120/E52E2E/FFFFFF?text=Kopi+Listrik'">
            </a>

            <!-- Menu -->
            <div class="hidden md:flex items-center space-x-12">
                <a href="{{ route('home') }}" class="text-white font-bold text-lg uppercase tracking-wide hover:text-yellow-300">
                    Beranda
                </a>
                <a href="{{ route('menu') }}" class="text-white font-bold text-lg uppercase tracking-wide hover:text-yellow-300">
                    Menu
                </a>
                <a href="{{ route('about') }}" class="text-white font-bold text-lg uppercase tracking-wide hover:text-yellow-300">
                    Tentang
                </a>
                <a href="{{ route('location') }}" class="text-white font-bold text-lg uppercase tracking-wide hover:text-yellow-300">
                    Lokasi
                </a>
            </div>

            <!-- Mobile Button -->
            <button id="mobile-menu-button" class="md:hidden text-white">
                <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="md:hidden hidden" id="mobile-menu">
        <div class="px-4 pt-3 pb-4 space-y-3 bg-red-700/80">
            <a href="{{ route('home') }}" class="block text-white font-medium uppercase">Beranda</a>
            <a href="{{ route('menu') }}" class="block text-white font-medium uppercase">Menu</a>
            <a href="{{ route('about') }}" class="block text-white font-medium uppercase">Tentang</a>
            <a href="{{ route('location') }}" class="block text-white font-medium uppercase">Lokasi</a>
        </div>
    </div>
</header>

<!-- ================= MAIN CONTENT ================= -->
<main>
    @yield('content')
</main>

<!-- ================= FOOTER ================= -->
<footer class="footer-bg text-white mt-0">
    <div class="max-w-7xl mx-auto py-14 px-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-14">

            <!-- Logo + Deskripsi -->
            <div>
                <img class="h-28 w-auto mb-6"
                     src="{{ asset('assets/images/logo.png') }}"
                     alt="Logo Kopi Listrik"
                     onerror="this.onerror=null;this.src='https://placehold.co/200x120/000/FFFF00?text=Kopi+Listrik'">
                
                <p class="text-gray-400 leading-relaxed max-w-xs">
                    Menghadirkan pengalaman kopi yang menghidupkan semangatmu. 
                    Setiap cangkir adalah karya seni yang dibuat dengan passion.
                </p>

                <!-- Sosial Media -->
                <div class="flex space-x-6 text-gray-400 mt-6">
                    <!-- Instagram -->
                    <a href="https://www.instagram.com/kopi_listrik?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-8 w-8"
                             viewBox="0 0 24 24">
                            <path d="M12 2.2c3.2 0 3.6 0 4.9.1 3 .1 4.5 1.6 4.6 4.6.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 3-1.6 4.5-4.6 4.6-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-3-.1-4.5-1.6-4.6-4.6-.1-1.3-.1-1.7-.1-4.9s0-3.6.1-4.9c.1-3 1.6-4.5 4.6-4.6 1.3-.1 1.7-.1 4.9-.1zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.6-2.1a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/>
                        </svg>
                    </a>
                    <!-- TikTok -->
                    <a href="https://www.tiktok.com/@kopi_listrik?is_from_webapp=1&sender_device=pc" class="hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-8 w-8"
                             viewBox="0 0 24 24">
                            <path d="M16.7 1.6c.2 2.1 1.6 3.6 3.6 3.8v3.4c-1.4.1-2.6-.3-3.8-1v7.3c0 3.9-2.6 6.6-6.4 6.8-1.6.1-3-.4-4.2-1.3A6.7 6.7 0 0 1 3.8 15c0-3.8 2.9-6.9 7.1-7.2 1-.1 2 .1 3 .4v3.7c-.7-.4-1.5-.6-2.3-.5-2.1.2-3.6 1.8-3.6 3.8s1.5 3.8 3.6 3.8c2 .1 3.4-1.4 3.4-3.7V1.6h3.7z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="space-y-3">
                <p class="text-lg font-bold mb-4">Navigasi</p>
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-white block">Beranda</a>
                <a href="{{ route('menu') }}" class="text-gray-400 hover:text-white block">Menu</a>
                <a href="{{ route('about') }}" class="text-gray-400 hover:text-white block">Tentang</a>
                <a href="{{ route('location') }}" class="text-gray-400 hover:text-white block">Lokasi</a>
            </div>

            <!-- Kontak -->
            <div>
                <p class="text-lg font-bold mb-4">Kontak</p>
                <p class="text-gray-400 leading-relaxed">
                    Jl. Imam Bonjol No.30,<br>
                    Mandaluki, Kademangan,<br>
                    Kecamatan Bondowoso,<br>
                    Kabupaten Bondowoso,<br>
                    Jawa Timur 68217,<br>
                    <br>
                    WhatsApp: <a href="https://wa.me/6285746111111" class="text-blue-400 hover:text-blue-600">085746111111</a><br>
                </p>
            </div>
        </div>

        <hr class="border-gray-700 my-10">

        <p class="text-center text-gray-500 text-sm">
            Copyright © Kopi Listrik. All rights reserved.
        </p>
    </div>
</footer>


<script>
    document.getElementById("mobile-menu-button").addEventListener("click", () => {
        document.getElementById("mobile-menu").classList.toggle("hidden");
    });
</script>

@yield('scripts')
</body>
</html>