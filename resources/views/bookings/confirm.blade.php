@extends('layouts.app')

@section('content')
<div class="py-12 bg-brand-cream-accent min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex items-center justify-between">
            <h1 class="text-3xl font-serif text-brand-green-dark">Konfirmasi Pemesanan</h1>
            <a href="{{ url()->previous() }}" class="text-brand-green hover:text-brand-gold transition-colors font-medium">
                <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-brand-green/10 overflow-hidden">
            <div class="p-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Room Info -->
                    <div class="md:w-1/3">
                        <img src="{{ $bookingData['room']->image }}" alt="{{ $bookingData['room']->name }}" class="w-full h-48 object-cover rounded-xl shadow-sm mb-4">
                        <h2 class="text-2xl font-serif text-brand-green-dark mb-2">{{ $bookingData['room']->name }}</h2>
                        <p class="text-brand-green/70 mb-4">{{ $bookingData['room']->type }}</p>
                        
                        <div class="flex items-center text-sm text-brand-green/80 mb-2">
                            <i class="fa-solid fa-bed w-6 text-brand-gold"></i> {{ $bookingData['room']->bed_type }}
                        </div>
                        <div class="flex items-center text-sm text-brand-green/80">
                            <i class="fa-solid fa-user-group w-6 text-brand-gold"></i> {{ $bookingData['guest_count'] }} Tamu
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="md:w-2/3 md:border-l border-brand-green/10 md:pl-8">
                        <h3 class="text-xl font-medium text-brand-green-dark mb-6 border-b border-brand-green/10 pb-4">Rincian Reservasi</h3>
                        
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-sm text-brand-green/60 mb-1">Check-in</p>
                                <p class="font-medium text-brand-green-dark">{{ \Carbon\Carbon::parse($bookingData['check_in'])->translatedFormat('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-brand-green/60 mb-1">Check-out</p>
                                <p class="font-medium text-brand-green-dark">{{ \Carbon\Carbon::parse($bookingData['check_out'])->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>

                        <div class="bg-brand-cream/30 rounded-xl p-6 mb-6">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-brand-green/70">Harga per malam</span>
                                <span class="text-brand-green-dark font-medium">Rp {{ number_format($bookingData['room']->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-brand-green/70">Durasi Menginap</span>
                                <span class="text-brand-green-dark font-medium">{{ $bookingData['nights'] }} Malam</span>
                            </div>
                            <div class="border-t border-brand-green/10 my-3"></div>
                            <div class="flex justify-between items-center">
                                <span class="font-serif text-lg text-brand-green-dark">Total Pembayaran</span>
                                <span class="font-serif text-2xl text-brand-gold">Rp {{ number_format($bookingData['total_price'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Payment Method Selector -->
                        <div class="mb-8 border-t border-brand-green/10 pt-6">
                            <h4 class="text-sm font-medium text-brand-green-dark mb-4"><i class="fa-solid fa-credit-card text-brand-gold mr-1.5"></i>Pilih Metode Pembayaran</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Bank Transfer -->
                                <label class="payment-method-card relative border border-slate-200 rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-brand-gold/60 transition-colors">
                                    <input type="radio" name="payment_method_option" value="Transfer Bank (VA)" checked class="sr-only" onchange="selectPaymentMethod(this)">
                                    <div class="w-5 h-5 rounded-full border border-slate-300 flex items-center justify-center bg-white shrink-0 radio-circle-dot">
                                        <div class="w-2.5 h-2.5 rounded-full bg-brand-gold hidden radio-dot-active"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-brand-cream flex items-center justify-center border border-brand-gold/10">
                                            <i class="fa-solid fa-building-columns text-brand-gold text-base"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold block text-brand-green-dark">Transfer Bank</span>
                                            <span class="text-[10px] text-slate-400 font-light block">Virtual Account</span>
                                        </div>
                                    </div>
                                </label>

                                <!-- E-Wallet -->
                                <label class="payment-method-card relative border border-slate-200 rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-brand-gold/60 transition-colors">
                                    <input type="radio" name="payment_method_option" value="E-Wallet (GoPay/Dana)" class="sr-only" onchange="selectPaymentMethod(this)">
                                    <div class="w-5 h-5 rounded-full border border-slate-300 flex items-center justify-center bg-white shrink-0 radio-circle-dot">
                                        <div class="w-2.5 h-2.5 rounded-full bg-brand-gold hidden radio-dot-active"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-brand-cream flex items-center justify-center border border-brand-gold/10">
                                            <i class="fa-solid fa-wallet text-brand-gold text-base"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold block text-brand-green-dark">E-Wallet</span>
                                            <span class="text-[10px] text-slate-400 font-light block">GoPay, OVO, Dana</span>
                                        </div>
                                    </div>
                                </label>

                                <!-- Credit Card -->
                                <label class="payment-method-card relative border border-slate-200 rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-brand-gold/60 transition-colors">
                                    <input type="radio" name="payment_method_option" value="Kartu Kredit/Debit" class="sr-only" onchange="selectPaymentMethod(this)">
                                    <div class="w-5 h-5 rounded-full border border-slate-300 flex items-center justify-center bg-white shrink-0 radio-circle-dot">
                                        <div class="w-2.5 h-2.5 rounded-full bg-brand-gold hidden radio-dot-active"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-brand-cream flex items-center justify-center border border-brand-gold/10">
                                            <i class="fa-solid fa-credit-card text-brand-gold text-base"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold block text-brand-green-dark">Kartu Kredit</span>
                                            <span class="text-[10px] text-slate-400 font-light block">Visa, Mastercard</span>
                                        </div>
                                    </div>
                                </label>

                                <!-- Cash on Arrival -->
                                <label class="payment-method-card relative border border-slate-200 rounded-xl p-4 flex items-center gap-3 cursor-pointer hover:border-brand-gold/60 transition-colors">
                                    <input type="radio" name="payment_method_option" value="Tunai di Tempat (Cash)" class="sr-only" onchange="selectPaymentMethod(this)">
                                    <div class="w-5 h-5 rounded-full border border-slate-300 flex items-center justify-center bg-white shrink-0 radio-circle-dot">
                                        <div class="w-2.5 h-2.5 rounded-full bg-brand-gold hidden radio-dot-active"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-brand-cream flex items-center justify-center border border-brand-gold/10">
                                            <i class="fa-solid fa-money-bill-wave text-brand-gold text-base"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold block text-brand-green-dark">Tunai</span>
                                            <span class="text-[10px] text-slate-400 font-light block">Bayar saat check-in</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Confirmation Form -->
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $bookingData['room']->id }}">
                            <input type="hidden" name="check_in" value="{{ $bookingData['check_in'] }}">
                            <input type="hidden" name="check_out" value="{{ $bookingData['check_out'] }}">
                            <input type="hidden" name="guest_count" value="{{ $bookingData['guest_count'] }}">
                            <input type="hidden" name="payment_method" id="final-payment-method" value="Transfer Bank (VA)">
                            
                            <button type="submit" class="w-full bg-brand-green-dark text-white font-medium py-4 rounded-xl hover:bg-brand-green transition-colors flex items-center justify-center gap-2 text-sm shadow-md">
                                <i class="fa-solid fa-check-circle text-base"></i>
                                Konfirmasi & Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectPaymentMethod(radio) {
        // Update final hidden input
        document.getElementById('final-payment-method').value = radio.value;
        
        // Reset card borders and dot displays
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.classList.remove('border-brand-gold', 'bg-brand-cream-accent/20');
            card.classList.add('border-slate-200');
            const dot = card.querySelector('.radio-dot-active');
            if (dot) dot.classList.add('hidden');
        });
        
        // Style selected card
        const selectedCard = radio.closest('.payment-method-card');
        selectedCard.classList.remove('border-slate-200');
        selectedCard.classList.add('border-brand-gold', 'bg-brand-cream-accent/20');
        const activeDot = selectedCard.querySelector('.radio-dot-active');
        if (activeDot) activeDot.classList.remove('hidden');
    }
    
    // Run once on load to initialize first checked radio styling
    document.addEventListener('DOMContentLoaded', function() {
        const checkedRadio = document.querySelector('input[name="payment_method_option"]:checked');
        if (checkedRadio) {
            selectPaymentMethod(checkedRadio);
        }
    });
</script>
@endsection
