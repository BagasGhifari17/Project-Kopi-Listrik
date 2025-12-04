<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Menggunakan kelas utilitas agar tidak perlu custom CSS yang kompleks */
        .admin-nav-item {
            /* Membuat background transparan secara default (White text on Red BG) */
            @apply flex items-center w-full px-4 py-2 rounded-lg font-semibold text-white hover:bg-white/20 transition;
        }
        .admin-sidebar-header {
            color: #EE2737;
            @apply text-xl font-extrabold block;
        }
        .btn-primary-admin {
            background-color: #EE2737;
            @apply text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 hover:bg-red-600 active:scale-95;
        }
        .admin-table th { 
            @apply px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider; 
        }
        .admin-table td { 
            @apply px-6 py-4 whitespace-nowrap text-sm text-gray-800; 
        }
    </style>
</head>
<body class="bg-gray-100">

{{-- CEK APAKAH INI HALAMAN LOGIN --}}
@if (Request::routeIs('admin.login'))
    <div class="flex items-center justify-center h-screen bg-gray-100">
        @yield('content')
    </div>
@else
    {{-- TAMPILAN DASHBOARD STANDAR (Hanya ditampilkan jika sudah login) --}}
    <div class="flex h-screen">
        <aside class="w-64 bg-[#EE2737] text-white flex flex-col">
            
          <div class="px-6 py-5 border-b border-red-900">
            <h1 class="text-xl font-extrabold tracking-wide">ADMIN PANEL</h1>
        </div>

         <!-- NAV -->
        <nav class="flex-1 px-4 py-4 space-y-2">

            <a href="{{ route('admin.menu.index') }}"
               class="flex items-center w-full px-4 py-2 bg-red-600 rounded-lg font-semibold text-white hover:bg-red-700 transition">
                ☕ <span class="ml-2">Menu Produk</span>
            </a>

            <a href="{{ route('admin.lokasi.index') }}"
               class="flex items-center w-full px-4 py-2 bg-red-600 rounded-lg font-semibold text-white hover:bg-red-700 transition">
                📍 <span class="ml-2">Lokasi</span>
            </a>

            <a href="{{ route('admin.testimoni.index') }}"
               class="flex items-center w-full px-4 py-2 bg-red-600 rounded-lg font-semibold text-white hover:bg-red-700 transition">
                ⭐ <span class="ml-2">Testimoni</span>
            </a>

            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center w-full px-4 py-2 mt-6 bg-white/20 rounded-lg font-semibold hover:bg-white/30 transition">
                ← <span class="ml-2">Lihat Web Publik</span>
            </a>

        </nav>
    </aside>

        <div class="flex-1 flex flex-col">
            <header class="flex justify-between items-center bg-white px-6 py-4 shadow">
                <h1 class="text-2xl font-bold text-gray-900">@yield('title')</h1>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-gray-600 hover:text-[#EE2737]">
                        Logout
                    </button>
                </form>
            </header>

            <main class="flex-1 p-8 overflow-y-auto">
                {{-- Success --}}
                @if (session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 mb-6 rounded">
                        <p class="font-bold">Berhasil</p>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif
                {{-- Error --}}
                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 mb-6 rounded">
                        <p class="font-bold">Error!</p>
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@endif

</body>
</html>