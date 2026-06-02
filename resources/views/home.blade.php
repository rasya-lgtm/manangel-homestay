@extends('layouts.app')

@section('title', 'Manangel Homestay - Temukan Kehangatan Rumah Kami')

@section('content')
<!-- Hero Section -->
<section class="relative bg-brand-cream py-20 lg:py-28 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Hero Details -->
        <div class="flex flex-col gap-6 max-w-xl">
            <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Kenyamanan Terbaik</span>
            <h1 class="font-serif font-bold text-4xl sm:text-5xl lg:text-6xl text-brand-green-dark leading-tight">
                Temukan <span class="text-brand-gold">kehangatan</span> Rumah di Manangel Homestay.
            </h1>
            <p class="text-slate-600 font-light leading-relaxed">
                Nikmati kenyamanan maksimal selayaknya rumah sendiri selama berada di kota. Kami menyediakan kamar yang bersih, fasilitas modern, dan suasana tenang yang ramah bagi keluarga maupun perjalanan bisnis Anda.
            </p>
            <div class="flex flex-wrap gap-4 mt-4">
                <a href="{{ route('rooms.index') }}" class="bg-brand-green text-white hover:bg-brand-green-dark px-8 py-3.5 rounded-lg font-medium transition duration-300 shadow-md">
                    Pesan Sekarang
                </a>
                <a href="{{ route('about') }}" class="border border-brand-green text-brand-green hover:bg-brand-green/5 px-8 py-3.5 rounded-lg font-medium transition duration-300">
                    Tentang Kami
                </a>
            </div>
        </div>
        
        <!-- Hero Image (Cozy Bedroom) -->
        <div class="relative">
            <!-- Background Blob -->
            <div class="absolute -top-10 -left-10 w-48 h-48 bg-brand-gold/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-brand-green/5 rounded-full blur-3xl"></div>
            
            <!-- Main Image Wrapper -->
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=800&q=80" alt="Bedroom Homestay" class="w-full h-[400px] object-cover hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-green-dark/30 to-transparent"></div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="bg-brand-green-dark text-white py-12 relative z-10">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        <div class="flex flex-col gap-1 border-r border-white/10 last:border-0">
            <span class="font-serif font-bold text-3xl sm:text-4xl text-brand-gold">386+</span>
            <span class="text-xs tracking-wider uppercase text-slate-300 font-light">Pengunjung Puas</span>
        </div>
        <div class="flex flex-col gap-1 md:border-r border-white/10 last:border-0">
            <span class="font-serif font-bold text-3xl sm:text-4xl text-brand-gold">50+</span>
            <span class="text-xs tracking-wider uppercase text-slate-300 font-light">Pilihan Kamar</span>
        </div>
        <div class="flex flex-col gap-1 border-r border-white/10 last:border-0">
            <span class="font-serif font-bold text-3xl sm:text-4xl text-brand-gold">70k+</span>
            <span class="text-xs tracking-wider uppercase text-slate-300 font-light">Testimoni</span>
        </div>
        <div class="flex flex-col gap-1">
            <span class="font-serif font-bold text-3xl sm:text-4xl text-brand-gold">15 th+</span>
            <span class="text-xs tracking-wider uppercase text-slate-300 font-light">Pengalaman Terbaik</span>
        </div>
    </div>
</section>

<!-- Homestay Nyaman Section -->
<section class="py-20 bg-brand-cream-accent">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Side Text & Quote -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Suasana Modern</span>
                <h2 class="font-serif font-bold text-3xl sm:text-4xl text-brand-green-dark leading-tight">
                    Homestay Nyaman dengan Suasana Modern
                </h2>
                
                <div class="border-l-4 border-brand-gold pl-4 py-2 my-2 italic text-slate-600 text-sm">
                    "Tempatnya bersih, nyaman, dan pelayanannya sangat memuaskan. Benar-benar serasa menginap di rumah sendiri dengan fasilitas hotel berbintang."
                    <span class="block font-semibold text-brand-green-dark mt-2 not-italic text-xs uppercase tracking-wider">— Sdr. Abdullah</span>
                </div>
                
                <p class="text-slate-600 font-light text-sm leading-relaxed">
                    Setiap sudut ruangan didesain secara detail dengan perpaduan warna hangat, interior modern, dan pencahayaan yang natural untuk memaksimalkan kenyamanan Anda selama beristirahat.
                </p>
            </div>
            
            <!-- Right Side Images Gallery Grid -->
            <div class="lg:col-span-7 grid grid-cols-3 gap-4">
                <div class="rounded-xl overflow-hidden shadow-lg h-60">
                    <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=400&q=80" alt="Interior 1" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                </div>
                <div class="rounded-xl overflow-hidden shadow-lg h-60 mt-6">
                    <img src="https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=400&q=80" alt="Interior 2" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                </div>
                <div class="rounded-xl overflow-hidden shadow-lg h-60">
                    <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=400&q=80" alt="Interior 3" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Highlight Section -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Fasilitas Utama</span>
        <h2 class="font-serif font-bold text-3xl sm:text-4xl text-brand-green-dark mt-2 mb-16">
            Layanan yang Memudahkan Penginapan Anda
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-md border border-brand-gold/10 flex flex-col items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 bg-brand-green-dark/5 text-brand-green-dark rounded-full flex items-center justify-center text-xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Resepsionis 24 Jam</h3>
                <p class="text-slate-500 font-light text-sm leading-relaxed">
                    Staf kami siap melayani proses check-in, check-out, serta kebutuhan Anda lainnya sepanjang waktu demi kelancaran masa menginap.
                </p>
                <a href="{{ route('services') }}" class="text-xs text-brand-gold hover:text-brand-green-dark font-medium mt-2 flex items-center gap-1">
                    Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Card 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-md border border-brand-gold/10 flex flex-col items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 bg-brand-green-dark/5 text-brand-green-dark rounded-full flex items-center justify-center text-xl">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Harga Terjangkau</h3>
                <p class="text-slate-500 font-light text-sm leading-relaxed">
                    Nikmati kenyamanan tinggal premium tanpa harus merogoh kocek dalam. Harga transparan dan bersaing untuk semua kategori kamar.
                </p>
                <a href="{{ route('services') }}" class="text-xs text-brand-gold hover:text-brand-green-dark font-medium mt-2 flex items-center gap-1">
                    Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Card 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-md border border-brand-gold/10 flex flex-col items-center gap-4 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 bg-brand-green-dark/5 text-brand-green-dark rounded-full flex items-center justify-center text-xl">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h3 class="font-serif font-semibold text-lg text-brand-green-dark">Fasilitas Lengkap</h3>
                <p class="text-slate-500 font-light text-sm leading-relaxed">
                    Mulai dari Wifi berkecepatan tinggi, AC dingin, sarapan sehat, hingga kolam renang yang bersih siap memanjakan masa tinggal Anda.
                </p>
                <a href="{{ route('services') }}" class="text-xs text-brand-gold hover:text-brand-green-dark font-medium mt-2 flex items-center gap-1">
                    Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-brand-cream-accent">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Feedback Pengunjung</span>
            <h2 class="font-serif font-bold text-3xl sm:text-4xl text-brand-green-dark mt-2">
                Testimoni Pengunjung Kami
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($reviews as $review)
                <div class="bg-white p-8 rounded-2xl shadow-md border border-slate-100 flex flex-col justify-between hover:shadow-lg transition duration-300 relative">
                    <!-- Quote Icon -->
                    <span class="absolute top-6 right-8 text-5xl font-serif text-brand-gold/10">“</span>
                    
                    <div>
                        <!-- Stars -->
                        <div class="flex text-brand-gold gap-1 mb-4">
                            @for($i = 0; $i < $review->rating; $i++)
                                <i class="fa-solid fa-star text-xs"></i>
                            @endfor
                            @for($i = $review->rating; $i < 5; $i++)
                                <i class="fa-regular fa-star text-xs"></i>
                            @endfor
                        </div>
                        <p class="text-slate-600 font-light text-sm leading-relaxed italic mb-6">
                            "{{ $review->comment }}"
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-3 border-t border-slate-100 pt-4 mt-2">
                        <div class="w-10 h-10 rounded-full bg-brand-green text-white flex items-center justify-center font-bold text-sm">
                            {{ substr($review->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-semibold text-brand-green-dark text-sm">{{ $review->name }}</h4>
                            <span class="text-xs text-slate-400 font-light">Tamu Terverifikasi</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
