@extends('layouts.app')

@section('title', 'Detail Homestay - HomeStay Indonesia')

@section('content')
<!-- Homestay Title & Header Gallery -->
<section class="py-8 bg-brand-cream border-b border-brand-gold/10">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Breadcrumb & Title -->
        <div class="mb-6">
            <span class="text-xs text-slate-400 font-light"><a href="{{ route('home') }}" class="hover:text-brand-gold">Home</a> &gt; Rooms</span>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mt-2">
                <div>
                    <h1 class="font-serif font-bold text-3xl md:text-4xl text-brand-green-dark">HomeStay Indonesia</h1>
                    <div class="flex items-center gap-3 mt-2 text-xs md:text-sm text-slate-500 font-light">
                        <div class="flex text-brand-gold gap-0.5">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <span>4.85 (120+ Review)</span>
                        <span>&bull;</span>
                        <span><i class="fa-solid fa-location-dot text-brand-gold mr-1"></i> Jakarta Selatan, Indonesia</span>
                    </div>
                </div>
                <div class="text-brand-green bg-brand-green/5 px-4 py-2 rounded-lg border border-brand-green/10 text-xs md:text-sm font-medium">
                    <i class="fa-solid fa-circle-check mr-1"></i> Terverifikasi & Resmi
                </div>
            </div>
        </div>

        <!-- Gallery Grid (1 Large left, 2 smaller stacked right) -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 h-[300px] md:h-[420px] rounded-2xl overflow-hidden shadow-md">
            <!-- Large Left -->
            <div class="md:col-span-8 h-full overflow-hidden">
                <img src="https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1200&q=80" alt="Homestay Main View" class="w-full h-full object-cover hover:scale-105 transition duration-500">
            </div>
            <!-- Stacked Right -->
            <div class="md:col-span-4 flex flex-row md:flex-col gap-4 h-full">
                <div class="w-1/2 md:w-full h-full md:h-1/2 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=600&q=80" alt="Homestay Bedroom View" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="w-1/2 md:w-full h-full md:h-1/2 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80" alt="Homestay Exterior View" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Dates Search Widget -->
<section class="bg-brand-cream-accent py-6 border-b border-brand-gold/15 sticky top-[76px] z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-6">
        <form action="{{ route('rooms.index') }}" method="GET" class="bg-white p-4 rounded-xl shadow-md border border-brand-gold/10 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Check In -->
            <div class="flex flex-col gap-1">
                <label for="check_in" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Check-In</label>
                <div class="relative">
                    <i class="fa-solid fa-calendar-days absolute left-3 top-3.5 text-slate-400 text-sm"></i>
                    <input type="date" name="check_in" id="check_in" value="{{ $checkIn }}" required min="{{ now()->format('Y-m-d') }}"
                           class="w-full border border-slate-200 rounded-lg pl-9 pr-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                </div>
            </div>
            
            <!-- Check Out -->
            <div class="flex flex-col gap-1">
                <label for="check_out" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Check-Out</label>
                <div class="relative">
                    <i class="fa-solid fa-calendar-days absolute left-3 top-3.5 text-slate-400 text-sm"></i>
                    <input type="date" name="check_out" id="check_out" value="{{ $checkOut }}" required min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="w-full border border-slate-200 rounded-lg pl-9 pr-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                </div>
            </div>

            <!-- Guests -->
            <div class="flex flex-col gap-1">
                <label for="guests" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Jumlah Tamu</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3 top-3.5 text-slate-400 text-sm"></i>
                    <input type="number" name="guests" id="guests" value="{{ $guests }}" required min="1" max="10"
                           class="w-full border border-slate-200 rounded-lg pl-9 pr-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="bg-brand-green hover:bg-brand-green-dark text-white font-medium py-2.5 rounded-lg transition duration-300 shadow-md text-xs h-10 w-full flex items-center justify-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Cek Ketersediaan</span>
            </button>
        </form>
    </div>
</section>

<!-- Main Rooms List & Details Section -->
<section class="py-12 bg-brand-cream">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Left Side: Rooms List -->
        <div class="lg:col-span-8 flex flex-col gap-8">
            <h2 class="font-serif font-bold text-2xl text-brand-green-dark border-b border-brand-gold/20 pb-4">
                Pilihan Kamar yang Tersedia
            </h2>

            @php
                $checkInCarbon = \Carbon\Carbon::parse($checkIn);
                $checkOutCarbon = \Carbon\Carbon::parse($checkOut);
                $nights = $checkInCarbon->diffInDays($checkOutCarbon);
                if ($nights <= 0) $nights = 1;
            @endphp

            @foreach($rooms as $room)
                <!-- Room Card -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-brand-gold/10 grid grid-cols-1 md:grid-cols-12 hover:shadow-xl transition duration-300">
                    <!-- Room Thumbnail -->
                    <div class="md:col-span-5 relative h-56 md:h-full overflow-hidden">
                        <img src="{{ $room->image }}" alt="{{ $room->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 bg-brand-green-dark/80 text-white font-medium text-[10px] uppercase tracking-wider px-3 py-1.5 rounded-full backdrop-blur-sm">
                            {{ $room->type }}
                        </span>
                    </div>

                    <!-- Room Info -->
                    <div class="md:col-span-7 p-6 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex justify-between items-start gap-4">
                                <h3 class="font-serif font-bold text-xl text-brand-green-dark"><a href="{{ route('rooms.show', $room->slug) }}" class="hover:text-brand-gold">{{ $room->name }}</a></h3>
                                <div class="flex items-center gap-1 text-xs text-brand-gold font-medium shrink-0">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ $room->rating }}</span>
                                </div>
                            </div>
                            <!-- Core Specs -->
                            <div class="flex gap-4 mt-2 text-[11px] text-slate-400 font-light">
                                <span><i class="fa-solid fa-arrows-left-right mr-1 text-brand-gold/60"></i> {{ $room->size }}</span>
                                <span><i class="fa-solid fa-bed mr-1 text-brand-gold/60"></i> {{ $room->bed_type }}</span>
                                <span><i class="fa-solid fa-eye mr-1 text-brand-gold/60"></i> {{ $room->view }}</span>
                            </div>
                            <p class="text-slate-500 font-light text-xs mt-3 leading-relaxed">
                                {{ $room->description }}
                            </p>
                            <!-- Amenities tags -->
                            <div class="flex flex-wrap gap-2 mt-4">
                                @foreach(array_slice($room->amenities, 0, 4) as $amenity)
                                    <span class="bg-slate-100 text-slate-600 text-[10px] px-2 py-1 rounded">
                                        {{ $amenity }}
                                    </span>
                                @endforeach
                                @if(count($room->amenities) > 4)
                                    <span class="bg-slate-100 text-slate-600 text-[10px] px-2 py-1 rounded">
                                        +{{ count($room->amenities) - 4 }} Lainnya
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Price & Action -->
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4 mt-2">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-light">Harga Permalam</span>
                                <span class="font-serif font-bold text-lg text-brand-green-dark">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                            </div>
                            <!-- Booking Button (Trigger Modal) -->
                            <button type="button" 
                                    onclick="openBookingModal('{{ $room->id }}', '{{ addslashes($room->name) }}', '{{ $room->price }}', '{{ $room->capacity }}', '{{ $checkIn }}', {{ $nights }}, {{ $guests }})"
                                    class="bg-brand-green hover:bg-brand-green-dark text-white font-medium px-5 py-2.5 rounded-lg text-xs transition duration-300 shadow-md flex items-center gap-1.5">
                                <i class="fa-solid fa-bookmark"></i>
                                <span>Pesan Sekarang</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Right Side: Sidebar Facilities & Rules -->
        <div class="lg:col-span-4 flex flex-col gap-8">
            <!-- Facility Section -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-brand-gold/10">
                <h3 class="font-serif font-bold text-lg text-brand-green-dark border-b border-brand-gold/20 pb-3 mb-4">
                    Fasilitas Homestay
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-utensils"></i></span>
                        <span class="text-xs text-slate-600 font-light">Cafe & Resto</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-wind"></i></span>
                        <span class="text-xs text-slate-600 font-light">AC Sejuk</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-person-swimming"></i></span>
                        <span class="text-xs text-slate-600 font-light">Kolam Renang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-square-parking"></i></span>
                        <span class="text-xs text-slate-600 font-light">Area Parkir</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-wifi"></i></span>
                        <span class="text-xs text-slate-600 font-light">Wifi Cepat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-shield-halved"></i></span>
                        <span class="text-xs text-slate-600 font-light">Keamanan 24 Jam</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-dumbbell"></i></span>
                        <span class="text-xs text-slate-600 font-light">Tempat Gym</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-brand-gold text-lg"><i class="fa-solid fa-shower"></i></span>
                        <span class="text-xs text-slate-600 font-light">Kamar Mandi Bersih</span>
                    </div>
                </div>

                <!-- Facilities images preview -->
                <div class="grid grid-cols-2 gap-2 mt-6">
                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=200&q=80" alt="Facility 1" class="rounded-lg h-24 w-full object-cover">
                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=200&q=80" alt="Facility 2" class="rounded-lg h-24 w-full object-cover">
                </div>
            </div>

            <!-- Location Map Section -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-brand-gold/10">
                <h3 class="font-serif font-bold text-lg text-brand-green-dark border-b border-brand-gold/20 pb-3 mb-4">
                    Lokasi Peta
                </h3>
                <div class="w-full h-48 rounded-lg overflow-hidden border border-slate-100">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2917711414434!2d106.8207865!3d-6.2252515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1m3!1d2448!2d106.8207865!3d-6.2252515!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1700000000000" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <span class="text-[11px] text-slate-500 font-light mt-3 block leading-relaxed">
                    <i class="fa-solid fa-map-pin text-brand-gold mr-1"></i> Jl. Puncak Indah Raya No. 45, Jakarta Selatan. Dekat MRT stasiun.
                </span>
            </div>

            <!-- House Rules Section -->
            <div class="bg-white p-6 rounded-2xl shadow-md border border-brand-gold/10">
                <h3 class="font-serif font-bold text-lg text-brand-green-dark border-b border-brand-gold/20 pb-3 mb-4">
                    Ketentuan Umum
                </h3>
                <ul class="flex flex-col gap-3 text-xs text-slate-600 font-light leading-relaxed">
                    <li class="flex items-start gap-2">
                        <i class="fa-regular fa-clock text-brand-gold mt-0.5"></i>
                        <span>Check-In mulai pukul 14.00 WIB.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-regular fa-clock text-brand-gold mt-0.5"></i>
                        <span>Check-Out maksimal pukul 12.00 WIB.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-ban text-brand-gold mt-0.5"></i>
                        <span>Dilarang membawa hewan peliharaan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fa-solid fa-ban text-brand-gold mt-0.5"></i>
                        <span>Dilarang merokok di dalam kamar.</span>
                    </li>
                </ul>
            </div>
        </div>
        
    </div>
</section>
@endsection
