@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<section class="relative bg-white py-0">
        
        {{-- Foto Hero (Wajib object-cover untuk full width/height container) --}}
        <div class="relative h-[80vh] overflow-hidden">
            <img class="w-full h-full object-cover object-center transition duration-500 hover:scale-105"
                 src="{{ asset('assets/images/about-hero.jpg') }}"
                 alt="Kopi Listrik Melayani Pelanggan"
                 onerror="this.onerror=null;this.src='https://placehold.co/1440x600/E52E2E/FFFFFF?text=FOTO+KAMI';">
            
            {{-- Overlay Gelap di Bawah Foto (Simulasi efek Figma) --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        {{-- CONTAINER KARTU DI BAWAH --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 absolute bottom-0 left-0 right-0 transform translate-y-1/3">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="md:col-span-1 bg-[#E52E2E] text-white p-6 rounded-lg shadow-2xl transition duration-300 hover:scale-[1.03] transform hover:shadow-red-500/50 cursor-pointer">
                    <h3 class="text-xl font-extrabold mb-3 uppercase">KOPI LISTRIK, MULAI RP 8.000</h3>
                    <p class="text-sm font-light mb-4">
                        Kopi Spesial dengan rasa yang membangkitkan semangat, harga bersahabat. Kami mengutamakan kualitas, kecepatan, dan kepuasan pelanggan di setiap sajian kopi.
                    </p>
                    {{-- TOMBOL PROMINEN --}}
                    <a href="{{ route('menu') }}" class="inline-block bg-white text-black text-xs px-4 py-2 rounded-full font-bold shadow-md transition duration-300 hover:bg-yellow-300 hover:shadow-lg">
                        Lihat Menu
                    </a>
                </div>

                <div class="bg-[#E52E2E] text-white p-6 rounded-lg shadow-2xl transition duration-300 hover:scale-[1.03] transform cursor-pointer">
                    <h3 class="text-xl font-extrabold mb-3 uppercase">JARINGAN KAMI LUAS</h3>
                    <p class="text-sm font-light mb-4">
                        Kami memiliki jaringan gerai yang luas dan mudah dijumpai dengan mobil listrik kami. Ini memastikan Anda bisa mendapatkan energi kopi Listrik kapan pun Anda membutuhkannya!
                    </p>
                    {{-- TOMBOL PROMINEN --}}
                    <a href="{{ route('location') }}" class="inline-block bg-white text-black text-xs px-4 py-2 rounded-full font-bold shadow-md transition duration-300 hover:bg-yellow-300 hover:shadow-lg">
                        Lihat Lokasi
                    </a>
                </div>

                <div class="bg-[#E52E2E] text-white p-6 rounded-lg shadow-2xl transition duration-300 hover:scale-[1.03] transform cursor-pointer">
                    <h3 class="text-xl font-extrabold mb-3 uppercase">PELAYANAN TERBAIK</h3>
                    <p class="text-sm font-light mb-4">
                        Kami hadir dengan pelayanan yang super ramah dan cepat, membuat waktu ngopi Anda menjadi sangat efisien. Kami berkomitmen memberikan pengalaman terbaik di setiap cangkir, dari awal hingga akhir.
                    </p>
                    {{-- TOMBOL CTA LAYANAN PELANGGAN --}}
                    <a href="https://wa.me/6285746111111" target="_blank" class="inline-block bg-white text-black text-xs px-4 py-2 rounded-full font-bold shadow-md transition duration-300 hover:bg-yellow-300 hover:shadow-lg">
                        Layanan Pelanggan
                    </a>
                </div>

            </div>
        </div>
    </section>

    <div class="h-40 md:h-48 bg-white"></div> 

<section class="py-16 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                
                {{-- GAMBAR KIRI - LEBIH BESAR & TANPA BORDER --}}
                <div class="relative flex justify-center md:justify-end">
                    <div class="max-w-xl rounded-xl overflow-hidden shadow-2xl transition duration-300 hover:shadow-black/50">
                        <img class="w-full h-auto object-cover rounded-xl"
                             src="{{ asset('assets/images/about-cup-image.jpg') }}"
                             alt="Ngopi dengan Energi Baru"
                             onerror="this.onerror=null;this.src='https://placehold.co/600x600/000/FFFFFF?text=NGOPI+ENERGI+BARU';">
                    </div>
                </div>

                {{-- TEKS KANAN --}}
                <div class="text-gray-700 leading-relaxed text-base md:pr-10">
                    {{-- HEADER DI PINDAH KE KIRI (text-left) --}}
                    <h2 class="text-2xl font-extrabold text-left text-gray-900 mb-10 tracking-wider">TENTANG KAMI KOPI LISTRIK</h2>
                    
                    <p class="mb-4">
                        <span class="font-bold text-gray-900">Kopi Listrik</span> adalah kedai kopi modern yang didirikan dengan semangat untuk menghadirkan minuman berkualitas tinggi dengan harga yang sangat bersahabat. Kami tidak hanya menjual kopi, tetapi juga sebuah pengalaman di mana setiap tegukan membangkitkan energi positif dan semangat baru.
                    </p>
                    <p class="mb-4">
                        Komitmen kami berfokus pada tiga pilar utama: <span class="font-bold text-gray-900">Cita Rasa Otentik</span> dari biji kopi pilihan, <span class="font-bold text-gray-900">Pelayanan Ramah</span> dari barista kami yang berdedikasi, serta <span class="font-bold text-gray-900">Suasana Nyaman</span> agar setiap pelanggan merasa betah dan ingin kembali lagi.
                    </p>
                    <p class="mb-4">
                        Kami menerapkan proses penyajian yang higienis dan cepat, menjadikan Kopi Listrik pilihan utama Anda. Kami hadir untuk menyajikan kopi yang simpel, enak, dan memberikan kegembiraan di setiap momen. Kami percaya bahwa kopi berkualitas tidak harus mahal, dan setiap orang berhak menikmati secangkir kebahagiaan setiap hari.
                    </p>
                    
                </div>
            </div>
        </div>
    </section>

{{-- SECTION "MISI & ENERGI KAMI" DENGAN TATA LETAK, WARNA, DAN UKURAN BARU --}}
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-[#EE2737] text-white">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                
                {{-- KIRI: TEKS MISI (Kolom 1) --}}
                <div class="order-2 md:order-1 md:pr-10">
                    {{-- HEADER DI SINI --}}
                    <h2 class="text-3xl font-extrabold text-left mb-8 tracking-wider">MISI & ENERGI KAMI</h2> 
                    
                    <p class="text-lg font-medium leading-relaxed mb-4">
                        Misi utama Kopi Listrik adalah menghadirkan pengalaman kopi bintang lima dengan harga yang bersahabat untuk semua kalangan. Kami berdedikasi untuk memberikan pelayanan yang ramah dan cepat, mengubah persepsi bahwa kopi spesial harus selalu mahal dan sulit dijangkau.
                    </p>
                    <p class="text-lg font-medium leading-relaxed">
                        Dengan semangat dan energi hangat yang sederhana, Kopi Listrik berkomitmen untuk memberikan pengalaman terbaik di setiap cangkir yang Anda nikmati. Kami memastikan setiap detail diperhatikan, dari biji kopi pilihan hingga senyum barista, untuk menciptakan momen kebahagiaan yang berkesan.
                    </p>
                </div>
                
                {{-- KANAN: GAMBAR MISI (Kolom 2) --}}
                <div class="order-1 md:order-2 relative flex justify-center md:justify-start">
                    <div class="max-w-xl rounded-xl overflow-hidden shadow-2xl transition duration-300 hover:shadow-black/50">
                        <img class="w-full h-auto object-cover rounded-xl"
                             src="{{ asset('assets/images/about-misi-image.jpg') }}"
                             alt="Ilustrasi Misi Kopi Listrik"
                             onerror="this.onerror=null;this.src='https://placehold.co/600x600/000/FFFFFF?text=MISI+IMAGE+BESAR';">
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection