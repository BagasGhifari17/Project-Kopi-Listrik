{{-- resources/views/home.blade.php atau welcome.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- BAGIAN 1 — HERO BANNER (FIXED & TIDAK PERNAH KEPOTONG) --}}
<section class="relative w-full h-screen overflow-hidden">
    <!-- Gambar background -->
    <img src="{{ asset('assets/images/top-banner.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover object-upper md:object-bottom"
         alt="Kopi Listrik Banner"
         onerror="this.src='https://placehold.co/2560x1440/E52E2E/FFFFFF?text=KOPI+LISTRIK'">

    <!-- Optional: overlay gelap biar tulisan/logo lebih jelas -->
    <div class="absolute inset-0 bg-black/"></div>

   

  {{-- WAVE + SHADOW SUPER CLEAN --}}
<div class="absolute bottom-0 left-0 w-full pointer-events-none">
    <svg viewBox="0 0 1440 150" class="w-full h-32 md:h-48" 
         preserveAspectRatio="none"
         style="filter: 
                drop-shadow(0 15px 25px rgba(0,0,0,0.3)) 
                drop-shadow(0 5px 10px rgba(0,0,0,0.2));">
        <path fill="#ffffff"
              d="M0,0 C320,140 1120,-20 1440,90 L1440,150 L0,150 Z">
        </path>
    </svg>
</div>
</section>

{{-- =================== BAGIAN 2 — PRODUK =================== --}}
<section class="py-20 bg-white"> {{-- Menggunakan py-20 sesuai snippet Anda --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center"> 
            <h2 class="text-3xl md:text-5xl font-black text-black tracking-wider mb-12">YUK COBA PRODUK KITA SEKARANG!</h2>
            
            {{-- CONTAINER SLIDER/SCROLLABLE - SCROLL SNAP DITERAPKAN --}}
            <div class="flex gap-8 overflow-x-auto pb-6 scrollbar-thin scrollbar-thumb-red-600 scrollbar-track-gray-200 snap-x snap-mandatory">
                
                {{-- DATA STATIS UNTUK SIMULASI 7 PRODUK SESUAI DESAIN --}}
                @php
                    $products = [
                        ['name' => 'KOPI AMERICANO', 'file' => 'product-americano.jpg'],
                        ['name' => 'KOPI SUSU LISTRIK', 'file' => 'product-susu-listrik.jpg'],
                        ['name' => 'COKELAT', 'file' => 'product-cokelat.jpg'],
                        ['name' => 'MATCHA', 'file' => 'product-matcha.jpg'],
                        ['name' => 'STRAWBERRY', 'file' => 'product-strawberry.jpg'],
                        ['name' => 'TARO', 'file' => 'product-taro.jpg'],
                        ['name' => 'THAI TEA', 'file' => 'product-thaitea.jpg'],
                    ];
                @endphp

                @foreach ($products as $product)
                {{-- WRAPPER DENGAN TAG ANCHOR KE HALAMAN MENU --}}
                <a href="{{ route('menu') }}" class="flex-shrink-0 w-64 snap-start group cursor-pointer">
                    <div class="bg-white rounded-2xl overflow-hidden shadow-2xl transition-transform group-hover:scale-105">
                        <img src="{{ asset('assets/images/' . $product['file']) }}"
                             class="w-full h-80 object-cover" {{-- h-80 sesuai snippet Anda --}}
                             alt="{{ $product['name'] }}"
                             onerror="this.src='https://placehold.co/300x400/E52E2E/FFFFFF?text={{ $product['name'] }}'">
                    </div>
                    <h3 class="mt-4 text-xl font-black text-black group-hover:text-[#E52E2E] transition">
                        {{ $product['name'] }}
                    </h3>
                </a>
                @endforeach
                
            </div>
        </div>
    </section>

{{-- =================== BAGIAN 3 — CERITA KITA =================== --}}
<section class="py-16 bg-white"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 shadow-2xl rounded-xl overflow-hidden">
                
                {{-- KIRI: TEKS DESKRIPSI (Sama dengan format About Page) --}}
                <div class="order-2 md:order-1 p-8 md:p-12 text-white bg-[#EE2737] flex flex-col justify-center">
                    <h2 class="text-3xl font-extrabold text-white mb-10 tracking-wider flex justify-center items-center">

                        CERITA KITA
                    </h2>
                    <p class="text-white mb-6 leading-relaxed text-m">
                        Didirikan pada April 2025, <span class="font-bold text-white">Kopi Listrik</span> adalah startup kopi yang bercita-cita membuat kopi spesial terbaik mudah dijangkau. Kami berkomitmen pada kualitas dan meningkatkan kualitas kopi dalam komunitas kita. Filosofi kami adalah bahwa kopi berkualitas tinggi harus dapat diakses oleh semua orang.
                    </p>
                    <p class="text-white leading-relaxed text-m">
                        Komitmen kami berfokus pada tiga pilar utama: <span class="font-bold text-white">Cita Rasa Otentik</span> dari biji kopi pilihan, <span class="font-bold text-white">Pelayanan Ramah</span> dari barista kami yang berdedikasi, serta <span class="font-bold text-white">Suasana Nyaman</span> agar setiap pelanggan merasa betah dan ingin kembali lagi. Kami memastikan setiap proses penyajian memenuhi standar higienis tertinggi.
                    </p>
                </div>
                
                {{-- KANAN: Foto dengan Background Hangat (Sama dengan format About Page) --}}
                <div class="order-1 md:order-2 relative p-4 md:p-8 flex items-center justify-center bg-[#EE2737]"> 
                    <div class="max-w-md relative rounded-xl overflow-hidden shadow-lg">
                         <img class="w-full h-auto object-cover rounded-xl"
                             src="{{ asset('assets/images/story-image.jpg') }}" 
                             alt="Foto Cerita Kita"
                             onerror="this.onerror=null;this.src='https://placehold.co/400x500/D4D4D4/000?text=Story+Image'">
                    </div>
                </div>

            </div>
        </div>
    </section>

{{-- =================== BAGIAN 4 — TESTIMONI =================== --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-center text-gray-900 mb-10 tracking-wider flex justify-center items-center">
            TESTIMONI
        </h2>

        <div class="overflow-x-auto pb-4">
            <div class="flex gap-6 snap-x snap-mandatory">

                @forelse ($testimonials as $testimonial)
                <div class="snap-start shrink-0 min-w-[300px] max-w-[300px] bg-gray-100 p-6 rounded-xl shadow-md border-b-4 border-[#E52E2E] transition duration-300 hover:shadow-xl hover:scale-[1.02]">
                    
                    <div class="flex items-start mb-4">
                        <p class="font-bold text-3xl text-[#E52E2E] mr-2">❝</p>
                        <p class="italic text-gray-700 text-base">"{{ $testimonial->message }}"</p>
                    </div>
                    
                    <div class="flex items-center justify-between mt-3">
                        <p class="font-bold text-sm text-gray-900">- {{ $testimonial->name }}</p>
                        <div class="flex text-yellow-500 text-sm">
                            @for ($i = 0; $i < $testimonial->rating; $i++)
                                <span class="transition duration-150 hover:scale-110">★</span>
                            @endfor
                        </div>
                    </div>

                </div>
                @empty
                    <p class="text-center text-gray-500 py-10 w-full">Belum ada testimoni. Silakan tambahkan melalui Admin Panel.</p>
                @endforelse

            </div>
        </div>

    </div>
</section>

{{-- =================== BAGIAN 5 — GRAB CTA / PHONE MOCKUP (BARU) =================== --}}
<section class="py-20 bg-black text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            {{-- KIRI: PHONE MOCKUP / FRAME (Tempat GIF) --}}
            <div class="relative flex justify-center">
                <div class="w-64 h-[500px] md:w-80 md:h-[600px] rounded-[3rem] border-[12px] border-white bg-gray-900 shadow-2xl relative overflow-hidden">
                    {{-- FRAME UNTUK GIF/VIDEO --}}
  
<img src="{{ asset('assets/images/grab-mockup.gif') }}" 
     alt="Simulasi Aplikasi" 
     class="w-full h-full object-cover rounded-[2.5rem] p-1 opacity-100"
     onerror="this.onerror=null;this.src='https://placehold.co/800x1200/444444/FFFFFF?text=GIF+PESANAN';">
                    
                </div>
            </div>

            {{-- KANAN: PROMO TEKS & CTA --}}
            <div>
                <h2 class="text-4xl md:text-3xl font-black mb-8 leading-tight">
                    Malas Keluar Tapi Pengen Ngopi? <br>Pesan Via Grab Aja
                </h2>
                
                <ol class="list-decimal pl-5 space-y-4 text-gray-300 text-lg mb-10">
                    <li>
                        <span class="font-bold text-white">Pilih Lokasimu</span><br>
                        Driver Grab akan datang ke kamu sesuai lokasi.
                    </li>
                    <li>
                        <span class="font-bold text-white">Pilih menu sesuai keinginanmu</span><br>
                        Pilih minuman siap minum kamu dengan harga mulai dari Rp8.000.
                    </li>
                    <li>
                        <span class="font-bold text-white">Metode pembayaran yang beragam dan Pelayanan cepat</span><br>
                        Bayar dengan QRIS atau Cash dan Driver akan sampai secepat mungkin.
                    </li>
                </ol>
                
                {{-- CTA Button --}}
                <a href="https://r.grab.com/g/6-20251129_231117_e0a8fba9a49546c3bfcd3599e80bd4e4_MEXMPS-6-C7MXFEBTHFW3A6" target="_blank" class="inline-block bg-[#E52E2E] text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition duration-300 hover:bg-red-700 hover:scale-105">
                    PESAN SEKARANG
                </a>
            </div>

        </div>
    </div>
</section>

{{-- =================== BAGIAN 5 — BANNER BAWAH ====================== --}}
<section class="relative w-full overflow-hidden">
    <img src="{{ asset('assets/images/bottom-banner.jpg') }}"
         class="w-full h-full object-cover md:object-fill"
         alt="Ayo Ngopi Bareng"
         onerror="this.onerror=null;this.src='https://placehold.co/1440x600/E52E2E/FFFFFF?text=BANNER+BAWAH';">

    
</section>
@endsection