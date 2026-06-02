@extends('layouts.app')

@section('title', 'Dashboard Tamu - Manangel Homestay')

@section('content')
<div class="py-12 bg-brand-cream min-h-[calc(100vh-76px-320px)]">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Welcome Alert / Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-2xl text-sm mb-8 flex items-center gap-3 shadow-sm animate-pulse">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <strong class="font-semibold text-green-900">Sukses!</strong>
                    <span class="block text-xs mt-0.5">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Profile Welcome Card -->
        <div class="bg-brand-green-dark text-white rounded-2xl p-8 mb-12 shadow-lg relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6 border-b-4 border-brand-gold">
            <!-- Background styling blobs -->
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/5 rounded-full blur-xl"></div>
            
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-16 h-16 rounded-full bg-brand-gold text-brand-green-dark font-serif font-bold text-2xl flex items-center justify-center shadow-md">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <span class="text-xs uppercase tracking-widest text-brand-gold font-bold">Selamat Datang</span>
                    <h2 class="font-serif font-bold text-2xl md:text-3xl mt-1 text-white">{{ Auth::user()->name }}</h2>
                    <span class="text-xs text-slate-300 font-light">{{ Auth::user()->email }} &bull; Anggota Terdaftar</span>
                </div>
            </div>
            
            <div class="relative z-10 shrink-0">
                <a href="{{ route('rooms.index') }}" class="bg-brand-cream text-brand-green-dark hover:bg-brand-gold hover:text-brand-green-dark px-6 py-3 rounded-lg font-medium transition duration-300 text-sm shadow-md inline-flex items-center gap-2">
                    <i class="fa-solid fa-calendar-plus"></i>
                    <span>Pesan Kamar Baru</span>
                </a>
            </div>
        </div>

        <!-- Bookings List Section -->
        <div class="bg-white rounded-2xl p-6 md:p-8 shadow-md border border-brand-gold/10">
            <h3 class="font-serif font-bold text-xl text-brand-green-dark border-b border-brand-gold/20 pb-4 mb-8">
                Riwayat Pemesanan Kamar Anda
            </h3>

            @if($bookings->isEmpty())
                <!-- Empty State -->
                <div class="py-16 text-center flex flex-col items-center gap-4">
                    <div class="w-20 h-20 rounded-full bg-slate-50 text-slate-300 flex items-center justify-center text-4xl mb-2">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h4 class="font-serif font-semibold text-lg text-brand-green-dark">Belum Ada Pemesanan</h4>
                    <p class="text-slate-400 font-light text-sm max-w-sm">
                        Anda belum melakukan reservasi kamar homestay. Jelajahi pilihan kamar kami yang nyaman dan mulailah menginap!
                    </p>
                    <a href="{{ route('rooms.index') }}" class="bg-brand-green text-white hover:bg-brand-green-dark px-6 py-3 rounded-lg font-medium transition duration-300 text-sm mt-2 shadow-md">
                        Jelajahi Pilihan Kamar
                    </a>
                </div>
            @else
                <!-- Responsive Booking Grid/Cards -->
                <div class="flex flex-col gap-6">
                    @foreach($bookings as $booking)
                        <div class="bg-slate-50/50 rounded-xl p-5 md:p-6 border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:border-brand-gold/20 transition duration-300">
                            <!-- Left: Room thumbnail & stay details -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                                <div class="w-24 h-20 rounded-lg overflow-hidden shrink-0 shadow-sm border border-slate-200">
                                    <img src="{{ $booking->room->image }}" alt="{{ $booking->room->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-3">
                                        <h4 class="font-serif font-bold text-brand-green-dark text-lg">{{ $booking->room->name }}</h4>
                                        <span class="bg-green-100 text-green-800 text-[10px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full">
                                            {{ $booking->status }}
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 font-light mt-1.5">
                                        <span><i class="fa-regular fa-calendar-days text-brand-gold/80 mr-1.5"></i> {{ $booking->check_in->format('d M Y') }} s/d {{ $booking->check_out->format('d M Y') }}</span>
                                        <span>&bull;</span>
                                        <span><i class="fa-solid fa-moon text-brand-gold/80 mr-1.5"></i> {{ $booking->check_in->diffInDays($booking->check_out) ?: 1 }} Malam</span>
                                        <span>&bull;</span>
                                        <span><i class="fa-solid fa-user-group text-brand-gold/80 mr-1.5"></i> {{ $booking->guest_count }} Tamu</span>
                                    </div>
                                    <div class="text-xs text-slate-500 font-light mt-1 flex items-center gap-1.5">
                                        <i class="fa-solid fa-credit-card text-brand-gold/80"></i>
                                        <span>Metode Pembayaran: <strong class="text-brand-green font-medium">{{ $booking->payment_method ?? 'Transfer Bank (VA)' }}</strong></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right: Total Price & Actions -->
                            <div class="flex items-center justify-between md:flex-col md:items-end gap-4 border-t border-slate-100 md:border-0 pt-4 md:pt-0">
                                <div class="md:text-right">
                                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-light block">Total Biaya</span>
                                    <span class="font-serif font-bold text-lg text-brand-green-dark">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('booking.pdf', $booking->id) }}"
                                            class="bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 px-4 py-2 rounded-lg text-xs font-medium transition duration-300 flex items-center gap-1.5 shadow-sm">
                                        <i class="fa-solid fa-download"></i>
                                        <span>E-Tiket PDF</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
