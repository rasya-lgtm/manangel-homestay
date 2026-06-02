@extends('layouts.app')

@section('title')
    {{ $room->name }} - Manangel Homestay
@endsection

@section('content')
@php
    $checkInCarbon = \Carbon\Carbon::parse($checkIn);
    $checkOutCarbon = \Carbon\Carbon::parse($checkOut);
    $nights = $checkInCarbon->diffInDays($checkOutCarbon);
    if ($nights <= 0) $nights = 1;
@endphp
<section class="py-8 bg-brand-cream border-b border-brand-gold/10">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('rooms.index') }}" class="text-xs text-brand-gold font-medium hover:underline flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Semua Kamar
            </a>
            <h1 class="font-serif font-bold text-3xl md:text-4xl text-brand-green-dark mt-4">{{ $room->name }}</h1>
            <div class="flex items-center gap-2 mt-2 text-xs md:text-sm text-slate-500 font-light">
                <div class="flex text-brand-gold gap-0.5">
                    <i class="fa-solid fa-star"></i>
                    <span>{{ $room->rating }} Rating</span>
                </div>
                <span>&bull;</span>
                <span>Tipe: {{ $room->type }}</span>
            </div>
        </div>

        <!-- Room Main Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-8">
            <!-- Left Panel: Gallery, Description, Amenities -->
            <div class="lg:col-span-8 flex flex-col gap-8">
                <!-- Large Image -->
                <div class="rounded-2xl overflow-hidden shadow-md h-[300px] md:h-[400px]">
                    <img src="{{ $room->image }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                </div>

                <!-- Room Description -->
                <div>
                    <h2 class="font-serif font-bold text-xl text-brand-green-dark border-b border-brand-gold/15 pb-2 mb-4">
                        Tentang Kamar Ini
                    </h2>
                    <p class="text-slate-600 font-light text-sm leading-relaxed">
                        {{ $room->description }}
                    </p>
                </div>

                <!-- Technical Specs -->
                <div class="bg-brand-cream-accent p-6 rounded-2xl border border-brand-gold/10 grid grid-cols-2 sm:grid-cols-4 gap-6">
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 font-bold block">Ukuran Kamar</span>
                        <span class="font-serif font-medium text-brand-green-dark text-sm mt-1 block"><i class="fa-solid fa-arrows-left-right text-brand-gold mr-1"></i> {{ $room->size }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 font-bold block">Tipe Ranjang</span>
                        <span class="font-serif font-medium text-brand-green-dark text-sm mt-1 block"><i class="fa-solid fa-bed text-brand-gold mr-1"></i> {{ $room->bed_type }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 font-bold block">Pemandangan</span>
                        <span class="font-serif font-medium text-brand-green-dark text-sm mt-1 block"><i class="fa-solid fa-eye text-brand-gold mr-1"></i> {{ $room->view }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase text-slate-400 font-bold block">Kapasitas Maksimal</span>
                        <span class="font-serif font-medium text-brand-green-dark text-sm mt-1 block"><i class="fa-solid fa-user-group text-brand-gold mr-1"></i> {{ $room->capacity }} Tamu</span>
                    </div>
                </div>

                <!-- Amenities -->
                <div>
                    <h2 class="font-serif font-bold text-xl text-brand-green-dark border-b border-brand-gold/15 pb-2 mb-4">
                        Fasilitas Kamar
                    </h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($room->amenities as $amenity)
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-brand-gold"></span>
                                <span class="text-xs text-slate-600 font-light">{{ $amenity }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Panel: Booking Card -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-brand-gold/10 sticky top-28">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <span class="text-xs text-slate-400 block font-light">Harga Permalam</span>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="font-serif font-bold text-2xl text-brand-green-dark">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                            <span class="text-slate-400 text-xs font-light">/ malam</span>
                        </div>
                    </div>

                    <!-- Booking Card Info -->
                    <div class="flex flex-col gap-4">
                        <div class="bg-brand-cream-accent/40 rounded-xl p-4 border border-brand-gold/5 flex flex-col gap-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-light">Kapasitas Maksimal</span>
                                <span class="font-serif font-bold text-brand-green-dark">{{ $room->capacity }} Tamu</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-light">Tipe Ranjang</span>
                                <span class="font-serif font-bold text-brand-green-dark">{{ $room->bed_type }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-light">Ukuran Kamar</span>
                                <span class="font-serif font-bold text-brand-green-dark">{{ $room->size }}</span>
                            </div>
                        </div>

                        <button type="button" 
                                onclick="openBookingModal('{{ $room->id }}', '{{ addslashes($room->name) }}', '{{ $room->price }}', '{{ $room->capacity }}', '{{ $checkIn }}', {{ $nights }}, {{ $guests }})"
                                class="w-full bg-brand-green hover:bg-brand-green-dark text-white font-medium py-3 rounded-lg transition duration-300 shadow-md text-xs mt-2 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-calendar-check"></i>
                            <span>Pesan Kamar Sekarang</span>
                        </button>
                    </div>
                    
                    <span class="text-[10px] text-slate-400 text-center block mt-4 font-light leading-relaxed">
                        Anda tidak akan dikenakan biaya sekarang. Pembayaran dilakukan secara aman saat konfirmasi e-tiket.
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
