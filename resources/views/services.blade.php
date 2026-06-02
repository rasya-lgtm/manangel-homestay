@extends('layouts.app')

@section('title', 'Layanan Kami - Manangel Homestay')

@section('content')
<!-- Header Page Banner -->
<section class="bg-brand-cream-accent py-12 border-b border-brand-gold/10">
    <div class="max-w-7xl mx-auto px-6">
        <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Layanan Kami</span>
        <h1 class="font-serif font-bold text-3xl sm:text-4xl text-brand-green-dark mt-1">Layanan Penginapan & Kenyamanan Tamu</h1>
    </div>
</section>

<!-- Services Grid Section -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-hotel"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Homestay Terbaik</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Setiap properti kami dirawat secara berkala dengan standar sanitasi internasional demi kebersihan optimal Anda.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Service 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-bed"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Kamar Modern</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Kamar dengan interior terkini, tempat tidur super nyaman, pendingin udara otomatis, dan televisi pintar di setiap unit.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Service 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Fasilitas Lengkap</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Akses internet berkecepatan tinggi, sarapan gratis setiap pagi, dan fasilitas mandi eksklusif.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Service 4 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Keamanan Terjaga</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Sistem pemantauan CCTV 24 jam di koridor dan gerbang, petugas keamanan siaga, dan kartu akses kamar elektronik.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Service 5 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-map-location-dot"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Lokasi Strategis</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Penginapan kami berada di lokasi prima, memudahkan perjalanan Anda ke pusat keramaian belanja maupun tempat sejarah.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>

            <!-- Service 6 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 hover:shadow-lg transition duration-300">
                <span class="w-12 h-12 rounded-xl bg-brand-green-dark/5 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-utensils"></i>
                </span>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Kuliner Tematik</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Dapur homestay kami menyediakan berbagai menu masakan lokal khas nusantara hingga hidangan barat pilihan koki terbaik.
                </p>
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold text-brand-gold hover:text-brand-green-dark transition duration-300 mt-2 flex items-center gap-1">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Section with Image -->
<section class="py-20 bg-brand-cream-accent">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
        <!-- Text details -->
        <div class="lg:col-span-6 flex flex-col gap-6">
            <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Kualitas Kami</span>
            <h2 class="font-serif font-bold text-3xl text-brand-green-dark leading-tight">
                Kami Hadirkan Layanan Terbaik untuk Kenyamanan Anda
            </h2>
            
            <ul class="flex flex-col gap-4 text-sm text-slate-700 font-light mt-2">
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-check text-brand-gold mt-1"></i>
                    <div>
                        <strong class="font-medium text-brand-green-dark">Pelayanan Responsif</strong>
                        <p class="text-slate-500 text-xs mt-0.5">Staf yang tanggap dan ramah siap mendengarkan serta membantu segala kendala penginapan Anda.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-check text-brand-gold mt-1"></i>
                    <div>
                        <strong class="font-medium text-brand-green-dark">Pilihan Kamar Terbaik</strong>
                        <p class="text-slate-500 text-xs mt-0.5">Beragam tipe kamar dirancang agar tamu merasa selayaknya di rumah sendiri.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3">
                    <i class="fa-solid fa-check text-brand-gold mt-1"></i>
                    <div>
                        <strong class="font-medium text-brand-green-dark">Gratis Konsultasi</strong>
                        <p class="text-slate-500 text-xs mt-0.5">Konsultasikan kebutuhan tanggal pemesanan, tipe kasur, atau panduan wisata daerah sekitar kami.</p>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Round image -->
        <div class="lg:col-span-6 flex justify-center">
            <div class="relative w-80 h-80 sm:w-96 sm:h-96 rounded-full overflow-hidden shadow-2xl border-4 border-white">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80" alt="Resort Facade" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-brand-green-dark/10"></div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Galeri Foto</span>
            <h2 class="font-serif font-bold text-3xl text-brand-green-dark mt-2">Galeri Homestay Terbaik</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=600&q=80" alt="Room 1" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80" alt="Room 2" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80" alt="Room 3" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=600&q=80" alt="Room 4" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=600&q=80" alt="Room 5" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64 group">
                <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=600&q=80" alt="Lobby" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            </div>
        </div>
    </div>
</section>
@endsection
