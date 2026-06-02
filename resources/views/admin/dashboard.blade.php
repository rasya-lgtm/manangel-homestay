@extends('layouts.app')

@section('title', 'Admin Dashboard - Manangel Homestay')

@section('content')
<div class="py-12 bg-brand-cream-accent min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Flash Alert -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-2xl text-sm mb-8 flex items-center gap-3 shadow-sm">
                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <strong class="font-semibold text-green-900">Berhasil!</strong>
                    <span class="block text-xs mt-0.5">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Dashboard Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-serif text-brand-green-dark">Admin Dashboard</h1>
                <p class="text-brand-green/70 mt-1 text-sm font-light">Kelola reservasi tamu, status pemesanan, dan laporan keuangan homestay</p>
            </div>
        </div>

        <!-- Statistics Cards Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <!-- Total Bookings -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-brand-green/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-brand-cream flex items-center justify-center text-brand-gold text-xl shrink-0">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <span class="block text-2xl font-serif font-bold text-brand-green-dark">{{ $stats['total'] }}</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Reservasi</span>
                </div>
            </div>

            <!-- Confirmed -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-brand-green/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <span class="block text-2xl font-serif font-bold text-green-700">{{ $stats['confirmed'] }}</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Terkonfirmasi</span>
                </div>
            </div>

            <!-- Completed -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-brand-green/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-house-circle-check"></i>
                </div>
                <div>
                    <span class="block text-2xl font-serif font-bold text-blue-700">{{ $stats['completed'] }}</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Selesai Menginap</span>
                </div>
            </div>

            <!-- Revenue -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-brand-green/10 flex items-center gap-4 col-span-2 sm:col-span-1">
                <div class="w-12 h-12 rounded-xl bg-brand-green/10 text-brand-green flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
                <div>
                    <span class="block text-lg font-serif font-bold text-brand-green">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Total Pendapatan</span>
                </div>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-brand-green/10 mb-8">
            <h3 class="text-sm font-medium text-brand-green-dark mb-4 flex items-center gap-2">
                <i class="fa-solid fa-sliders text-brand-gold"></i>
                <span>Filter & Cari Reservasi</span>
            </h3>
            
            <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search -->
                <div class="flex flex-col gap-1">
                    <label for="search" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Cari Tamu / Kamar</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-3.5 text-slate-400 text-xs"></i>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nama, email, atau kamar..."
                               class="w-full border border-slate-200 rounded-lg pl-9 pr-3 py-2 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="flex flex-col gap-1">
                    <label for="status" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Status</label>
                    <select name="status" id="status" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-600 focus:outline-none focus:border-brand-gold bg-white">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Payment Method Filter -->
                <div class="flex flex-col gap-1">
                    <label for="payment_method" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-600 focus:outline-none focus:border-brand-gold bg-white">
                        <option value="">Semua Metode</option>
                        <option value="Transfer Bank (VA)" {{ request('payment_method') == 'Transfer Bank (VA)' ? 'selected' : '' }}>Transfer Bank (VA)</option>
                        <option value="E-Wallet (GoPay/Dana)" {{ request('payment_method') == 'E-Wallet (GoPay/Dana)' ? 'selected' : '' }}>E-Wallet (GoPay/Dana)</option>
                        <option value="Kartu Kredit/Debit" {{ request('payment_method') == 'Kartu Kredit/Debit' ? 'selected' : '' }}>Kartu Kredit/Debit</option>
                        <option value="Tunai di Tempat (Cash)" {{ request('payment_method') == 'Tunai di Tempat (Cash)' ? 'selected' : '' }}>Tunai di Tempat (Cash)</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-grow bg-brand-green hover:bg-brand-green-dark text-white font-medium py-2 rounded-lg transition duration-300 text-xs shadow-sm flex items-center justify-center gap-1.5 h-[34px]">
                        <i class="fa-solid fa-filter"></i>
                        <span>Terapkan</span>
                    </button>
                    @if(request()->anyFilled(['search', 'status', 'payment_method']))
                        <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium py-2 px-3 rounded-lg transition duration-300 text-xs flex items-center justify-center h-[34px]" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Bookings Table Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-brand-green/10 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-brand-cream/50 text-brand-green-dark text-xs border-b border-brand-green/10 uppercase tracking-wider">
                            <th class="py-4 px-6 font-semibold">ID</th>
                            <th class="py-4 px-6 font-semibold">Tamu</th>
                            <th class="py-4 px-6 font-semibold">Kamar</th>
                            <th class="py-4 px-6 font-semibold">Menginap</th>
                            <th class="py-4 px-6 font-semibold">Pembayaran</th>
                            <th class="py-4 px-6 font-semibold">Total Harga</th>
                            <th class="py-4 px-6 font-semibold">Status</th>
                            <th class="py-4 px-6 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-green/5 text-sm">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-brand-cream/10 transition-colors">
                            <!-- Booking ID -->
                            <td class="py-4 px-6 text-slate-400 font-medium">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                            
                            <!-- Tamu Info -->
                            <td class="py-4 px-6">
                                <div class="font-medium text-brand-green-dark">{{ $booking->user->name }}</div>
                                <div class="text-xs text-slate-400 font-light mt-0.5">{{ $booking->user->email }}</div>
                            </td>
                            
                            <!-- Room Info -->
                            <td class="py-4 px-6 font-medium text-brand-green">
                                {{ $booking->room->name }}
                                <span class="block text-[10px] text-slate-400 font-light mt-0.5">{{ $booking->room->type }}</span>
                            </td>
                            
                            <!-- Stay details -->
                            <td class="py-4 px-6">
                                <div class="text-brand-green-dark text-xs font-semibold">{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</div>
                                <div class="text-slate-400 text-[10px] font-light mt-0.5">s/d {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</div>
                                <div class="text-slate-400 text-[10px] font-bold mt-1 bg-slate-100 rounded px-1.5 py-0.5 inline-block">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) ?: 1 }} Malam &bull; {{ $booking->guest_count }} Tamu
                                </div>
                            </td>

                            <!-- Payment Method -->
                            <td class="py-4 px-6">
                                <div class="text-xs text-brand-green-dark font-medium flex items-center gap-1.5">
                                    <i class="fa-solid fa-credit-card text-brand-gold/80 text-[11px]"></i>
                                    <span>{{ $booking->payment_method ?? 'Transfer Bank (VA)' }}</span>
                                </div>
                            </td>
                            
                            <!-- Price -->
                            <td class="py-4 px-6 font-semibold text-brand-gold">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            
                            <!-- Status Badges -->
                            <td class="py-4 px-6">
                                @if($booking->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                        Pending
                                    </span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Confirmed
                                    </span>
                                @elseif($booking->status === 'completed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Completed
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Cancelled
                                    </span>
                                @endif
                            </td>

                            <!-- Action buttons -->
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <!-- Confirm/Approve action (For Pending or Cancelled) -->
                                    @if($booking->status === 'pending' || $booking->status === 'cancelled')
                                        <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 transition-colors flex items-center justify-center shadow-sm" title="Konfirmasi Reservasi">
                                                <i class="fa-solid fa-circle-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Complete action (For Confirmed) -->
                                    @if($booking->status === 'confirmed')
                                        <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors flex items-center justify-center shadow-sm" title="Selesaikan Masa Menginap">
                                                <i class="fa-solid fa-house-chimney-user"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Cancel action (For Pending or Confirmed) -->
                                    @if($booking->status === 'pending' || $booking->status === 'confirmed')
                                        <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors flex items-center justify-center shadow-sm" title="Batalkan Reservasi">
                                                <i class="fa-solid fa-ban text-[11px]"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Print E-Ticket PDF -->
                                    <a href="{{ route('booking.pdf', $booking->id) }}" class="w-8 h-8 rounded-lg bg-brand-cream text-brand-green hover:bg-brand-gold hover:text-white transition-colors flex items-center justify-center shadow-sm" title="Cetak PDF">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="py-16 text-center text-brand-green/50">
                                <i class="fa-solid fa-inbox text-5xl mb-4 opacity-40 block"></i>
                                <span class="font-serif text-lg font-bold block mb-1">Tidak ada data reservasi</span>
                                <span class="text-xs text-slate-400 font-light block">Coba sesuaikan kata kunci pencarian atau filter Anda.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
