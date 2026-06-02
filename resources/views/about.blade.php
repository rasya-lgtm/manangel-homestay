@extends('layouts.app')

@section('title', 'Tentang Kami - Manangel Homestay')

@section('content')
<!-- Header Page Banner -->
<section class="bg-brand-cream-accent py-12 border-b border-brand-gold/10">
    <div class="max-w-7xl mx-auto px-6">
        <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Tentang Kami</span>
        <h1 class="font-serif font-bold text-3xl sm:text-4xl text-brand-green-dark mt-1">Kenyamanan dan Kehangatan Menginap</h1>
    </div>
</section>

<!-- Main Story Section -->
<section class="py-20 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Left Grid: Large Gallery Images -->
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl overflow-hidden shadow-md h-64">
                    <img src="https://images.unsplash.com/photo-1540553016722-983e48a2cd10?auto=format&fit=crop&w=400&q=80" alt="Resort Pool" class="w-full h-full object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-80 -mt-8">
                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=400&q=80" alt="Lounge Area" class="w-full h-full object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-64 -mt-8">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=400&q=80" alt="Garden View" class="w-full h-full object-cover">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-64">
                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=400&q=80" alt="Relaxing Pool Side" class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Right Details: Heading & Lists -->
            <div class="flex flex-col gap-6">
                <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Nilai Pelayanan Kami</span>
                <h2 class="font-serif font-bold text-3xl text-brand-green-dark leading-tight">
                    Kami Menyediakan Homestay Nyaman dengan Pelayanan Terbaik
                </h2>
                <p class="text-slate-600 font-light leading-relaxed">
                    Manangel Homestay didirikan dengan tujuan sederhana: menghadirkan akomodasi berkualitas tinggi yang memadukan fasilitas modern dengan kehangatan keramahan lokal Indonesia. Kami berkomitmen menjaga kebersihan dan kenyamanan Anda sepanjang hari.
                </p>
                
                <!-- Highlights List -->
                <ul class="flex flex-col gap-4 text-sm text-slate-700 font-light mt-2">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-brand-gold/15 text-brand-gold flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                        <div>
                            <strong class="font-medium text-brand-green-dark">Pilihan Homestay Berkualitas</strong>
                            <p class="text-slate-500 text-xs mt-0.5">Kamar dengan standar kenyamanan, kasur berkualitas tinggi, dan AC dingin.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-brand-gold/15 text-brand-gold flex items-center justify-center shrink-0 mt-0.5"><i class="fa-solid fa-check text-xs"></i></span>
                        <div>
                            <strong class="font-medium text-brand-green-dark">Akomodasi di Lokasi Strategis</strong>
                            <p class="text-slate-500 text-xs mt-0.5">Dekat dengan tempat-tempat wisata menarik, kuliner khas, dan sarana transportasi publik.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Timeline / Steps Section -->
<section class="py-20 bg-brand-cream-accent">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Proses Mudah</span>
            <h2 class="font-serif font-bold text-3xl text-brand-green-dark mt-2">
                Kami Memberikan Langkah Kerja Yang Mudah
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 text-center items-center hover:shadow-md transition duration-300">
                <span class="font-serif font-bold text-3xl text-brand-gold">01</span>
                <h3 class="font-serif font-semibold text-brand-green-dark">Check In</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Lakukan pemesanan online, lalu datang ke lokasi dengan membawa bukti konfirmasi untuk check-in instan.
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 text-center items-center hover:shadow-md transition duration-300">
                <span class="font-serif font-bold text-3xl text-brand-gold">02</span>
                <h3 class="font-serif font-semibold text-brand-green-dark">Daily Cleaning</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Staf kami membersihkan kamar Anda secara terjadwal setiap hari demi menjaga higienitas dan kesegaran kamar.
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 text-center items-center hover:shadow-md transition duration-300">
                <span class="font-serif font-bold text-3xl text-brand-gold">03</span>
                <h3 class="font-serif font-semibold text-brand-green-dark">Lakukan Pembayaran</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    Bayar secara aman lewat transfer bank lokal atau kartu kredit saat memesan via platform online kami.
                </p>
            </div>
            
            <!-- Step 4 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-brand-gold/5 flex flex-col gap-4 text-center items-center hover:shadow-md transition duration-300">
                <span class="font-serif font-bold text-3xl text-brand-gold">04</span>
                <h3 class="font-serif font-semibold text-brand-green-dark">Dapatkan Konfirmasi</h3>
                <p class="text-slate-500 font-light text-xs leading-relaxed">
                    E-tiket pemesanan dan petunjuk arah ke homestay akan dikirimkan otomatis ke WhatsApp/Email Anda.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
