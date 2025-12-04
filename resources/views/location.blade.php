@extends('layouts.app')

@section('title', 'Lokasi Kopi Listrik')

@section('content')

{{-- DATA HANDLING: Mengelompokkan lokasi berdasarkan kategori --}}
@php
    $groupedLocations = $locations->groupBy('category');
    // Tentukan urutan kategori yang diinginkan
    $categoryOrder = ['Situbondo', 'Bondowoso'];
    
    // Filter dan urutkan
    $filteredGroupedLocations = collect($categoryOrder)
        ->mapWithKeys(function ($category) use ($groupedLocations) {
            return [$category => $groupedLocations->get($category)];
        })
        ->filter();
@endphp

{{-- HERO BANNER LOKASI - FULL SCREEN + TIDAK PERNAH KEPOTONG --}}
<section class="relative min-h-screen bg-cover bg-center bg-no-repeat flex items-center justify-center overflow-hidden"
         style="background-image: url('{{ asset('assets/images/location-hero-bg.jpg') }}');"
         onerror="this.style.backgroundImage='ur[](https://placehold.co/2560x1440/E52E2E/FFFFFF?text=LOKASI+KAMI)'">
    
</section>

    <div id="sticky-nav-wrapper" class="bg-[#EE2737] sticky-top-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-6 overflow-x-auto py-3 whitespace-nowrap scrollbar-hide">
                
                @foreach ($filteredGroupedLocations as $category => $items)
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
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> 

{{-- ISI LOKASI --}}
<div class="max-w-7xl mx-auto px-6 py-16">
    
    @forelse($filteredGroupedLocations as $category => $items)
        @php $slug = Str::slug($category) @endphp
        <section id="{{ $slug }}" class="mb-24 scroll-mt-32">
            <h2 class="text-3xl md:text-3xl font-black text-[#EE2737] mb-12 flex items-center gap-4">
                <span class="text-3xl">📍</span> {{ strtoupper($category) }}
            </h2>

            {{-- Info Box Lokasi --}}
            <div class="mb-12 bg-gradient-to-r from-[#EE2737] to-[#C91C2A] rounded-3xl p-8 md:p-12 shadow-2xl">
                <div class="text-center text-white">
                    <h3 class="text-2xl md:text-3xl font-black mb-4">
                        ⚡ Kopi Listrik {{ $category }} ⚡
                    </h3>
                    <p class="text-lg md:text-xl font-medium leading-relaxed max-w-3xl mx-auto">
                        Nikmati sensasi kopi premium kami yang tersebar di <span class="font-black">{{ $category }}</span>! 
                        Temukan cabang terdekat dan rasakan pengalaman ngopi yang bikin melek setiap hari.
                    </p>
                </div>
            </div>

            {{-- Tabel Lokasi --}}
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <table class="w-full">
                    <thead class="bg-black text-white">
                        <tr>
                            <th class="px-8 py-6 text-left text-sm font-bold uppercase">Nama Agen</th>
                            <th class="px-8 py-6 text-center text-sm font-bold uppercase">WhatsApp</th>
                            <th class="px-8 py-6 text-left text-sm font-bold uppercase">Alamat</th>
                            <th class="px-8 py-6 text-center text-sm font-bold uppercase">Google Maps</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($items as $loc)
                        <tr class="hover:bg-yellow-50 transition">
                            <td class="px-8 py-6 font-semibold text-gray-900">{{ $loc->name }}</td>
                            <td class="px-8 py-6 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="font-bold text-gray-800">{{ $loc->whatsapp_number }}</span>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/','', $loc->whatsapp_number) }}"
                                       class="inline-block px-5 py-2 bg-green-500 text-white font-bold rounded-full hover:bg-green-600 transition shadow-md text-sm">
                                       Chat WA
                                    </a>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-gray-700 max-w-xs">{{ $loc->address }}</td>
                            <td class="px-8 py-6 text-center">
                                <a href="{{ $loc->gmaps_link }}" target="_blank"
                                   class="inline-block px-6 py-3 bg-[#E52E2E] text-white font-bold rounded-full hover:bg-red-700 transition shadow-md">
                                   Buka Maps
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="text-center py-20">
            <p class="text-2xl text-gray-500">Belum ada lokasi yang tersedia.</p>
        </div>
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
        top: 6rem; 
        z-index: 40; 
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    
    /* Styling untuk link aktif */
    .category-link.active {
        color: #FACC15; 
    }
    
    /* Styling Tabel untuk Mobile (mengikuti desain tabel dasar Anda) */
    @media (max-width: 640px) {
        table, thead, tbody, th, td, tr { 
            display: block; 
        }
        thead tr { 
            position: absolute;
            top: -9999px;
            left: -9999px;
        }
        tr { border: 1px solid #ccc; margin-bottom: 10px; border-radius: 8px; }
        td { 
            border: none;
            border-bottom: 1px solid #eee; 
            position: relative;
            padding-left: 50% !important; 
            text-align: right !important;
        }
        td:before { 
            position: absolute;
            top: 0;
            left: 6px;
            width: 45%; 
            padding-right: 10px; 
            white-space: nowrap;
            text-align: left;
            font-weight: bold;
            color: #E52E2E;
        }
        /* Memberikan label ke setiap sel (td) untuk mobile view */
        td:nth-of-type(1):before { content: "Nama"; }
        td:nth-of-type(2):before { content: "Nomer Whatsapp"; }
        td:nth-of-type(3):before { content: "Alamat"; }
        td:nth-of-type(4):before { content: "Link Google Maps"; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const navLinks = document.querySelectorAll('.category-link');
        const sections = document.querySelectorAll('section[id]');
        const navWrapper = document.querySelector('.sticky-top-nav');
        
        if (!navWrapper) return;
        
        const navHeight = navWrapper.offsetHeight;
        const headerHeight = 112; // h-28 * 4px = 112px, tinggi header utama

        // Fungsi untuk menyorot link aktif saat scroll
        const highlightNav = () => {
            let current = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop - headerHeight - navHeight - 30; // buffer 30px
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
        
        if (sections.length > 0) {
            highlightNav();
        }
    });
</script>
@endsection