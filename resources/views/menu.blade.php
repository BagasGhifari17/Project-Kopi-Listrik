@extends('layouts.app')

@section('title', 'Menu Kopi Listrik')

@section('content')

{{-- DATA HANDLING: Memastikan urutan kategori yang benar --}}
@php
    // Kelompokkan menu berdasarkan kategori yang diambil dari database
    $groupedMenus = $menus->groupBy('category');
    
    // Tentukan urutan kategori yang diinginkan sesuai permintaan
    $categoryOrder = ['Kopi Hitam', 'Kopi Susu', 'Non Kopi', 'Teh'];
    
    // Filter $groupedMenus agar hanya berisi kategori yang ada dalam $categoryOrder
    $filteredGroupedMenus = collect($categoryOrder)
        ->mapWithKeys(function ($category) use ($groupedMenus) {
            return [$category => $groupedMenus->get($category)];
        })
        ->filter(); // Hapus kategori yang tidak ada datanya
@endphp

    <section class="relative h-[60vh] bg-gray-100 overflow-hidden">
        <img class="w-full h-full object-cover object-center transition duration-500 hover:scale-[1.03]"
             src="{{ asset('assets/images/menu-hero-banner.jpg') }}"
             alt="Varian Produk Kopi Listrik"
             onerror="this.onerror=null;this.src='https://placehold.co/1440x700/E52E2E/FFFFFF?text=MENU+HERO';">
        
        
    </section>

    <div id="sticky-nav-wrapper" class="bg-[#EE2737] sticky-top-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-6 overflow-x-auto py-3 whitespace-nowrap scrollbar-hide">
                
                @foreach ($filteredGroupedMenus as $category => $items)
                    @php $slug = Str::slug($category); @endphp
                    <a href="#{{ $slug }}" 
                       data-target="{{ $slug }}"
                       class="category-link text-white font-bold uppercase transition duration-200 hover:text-[#FACC15] px-2"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

    @forelse ($filteredGroupedMenus as $category => $items)
    
    @php $slug = Str::slug($category); @endphp
    
    {{-- Section per Kategori --}}
    <section id="{{ $slug }}" class="mb-16 pt-2">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b-4 border-gray-300 pb-2 inline-block uppercase transition duration-300 hover:text-[#E52E2E]">{{ $category }}</h2>

        {{-- Grid Menu Produk --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach ($items as $menu)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transition duration-300 hover:shadow-2xl hover:scale-[1.01] cursor-pointer border border-gray-100">
                
                <img class="w-full h-56 object-cover object-center"
                     src="{{ $menu->photo_path ? asset('storage/' . $menu->photo_path) : 'https://placehold.co/600x400/E52E2E/FFFFFF?text=PRODUK' }}"
                     alt="Foto {{ $menu->product_name }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/600x400/E52E2E/FFFFFF?text=PRODUK';">

                <div class="p-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-1 transition duration-200 hover:text-[#E52E2E]">{{ $menu->product_name }}</h3>
                    <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $menu->description }}</p>
                    <p class="text-2xl font-extrabold text-[#E52E2E] mb-2">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>

 
                </div>
            </div>
            @endforeach
        </div>
    </section>

    @empty
        <p class="text-center text-xl text-gray-500 py-10">
            Menu belum ditambahkan. Silakan tambahkan melalui halaman Admin.
        </p>
    @endforelse
    </div>
@endsection

@section('scripts')
<style>
    /* Menyembunyikan scrollbar di Firefox */
    .scrollbar-hide {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    /* Menyembunyikan scrollbar di Chrome, Safari, dan Opera */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    /* Styling untuk membuat NAV menempel di bawah header utama */
    .sticky-top-nav {
        position: sticky;
        /* Tinggi header utama (h-28) adalah 7rem. Jadi menempel di 7rem dari atas */
        top: 6rem; 
        z-index: 40; /* di bawah header utama (z-50) */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    /* Styling untuk link aktif */
    .category-link.active {
        color: #FACC15; 
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('.category-link');
        const sections = document.querySelectorAll('section[id]');
        const navHeight = document.querySelector('.sticky-top-nav').offsetHeight;
        const headerHeight = 112; // h-28 * 4px = 112px

        // Fungsi untuk menyorot link aktif saat scroll
        const highlightNav = () => {
            let current = '';

            sections.forEach(section => {
                // Tambahkan headerHeight agar link aktif sebelum section menghilang di bawah header
                const sectionTop = section.offsetTop - headerHeight - navHeight - 20; 
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').substring(1) === current) {
                    link.classList.add('active');
                }
            });
        };
        
        // Fungsi untuk smooth scroll saat link diklik
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - headerHeight - navHeight,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Event listeners
        window.addEventListener('scroll', highlightNav);
        window.addEventListener('load', highlightNav);
    });
</script>
@endsection