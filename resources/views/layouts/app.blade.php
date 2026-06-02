<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Manangel Homestay - Kenyamanan dan Kehangatan Menginap')</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Temukan kehangatan rumah di Manangel Homestay. Menyediakan kamar deluxe, executive, premier, superior, dan private dengan pelayanan terbaik dan suasana modern.">
    <meta name="keywords" content="homestay, penginapan, manangel homestay, sewa kamar, hotel indonesia, liburan">
    <meta name="author" content="Manangel Homestay">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-cream text-slate-800 font-sans min-h-screen flex flex-col">

    <!-- Header Navigation -->
    <header class="bg-brand-cream border-b border-brand-gold/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="font-serif font-bold text-xl md:text-2xl text-brand-green-dark tracking-wide flex items-center gap-2">
                <i class="fa-solid fa-hotel text-brand-gold"></i>
                <span>MANANGEL HOMESTAY</span>
            </a>
            
            <!-- Navigation Menu -->
            <nav class="hidden md:flex items-center gap-8 font-medium text-brand-green-dark">
                <a href="{{ route('home') }}" class="hover:text-brand-gold transition duration-300 {{ Request::routeIs('home') ? 'text-brand-gold font-semibold' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="hover:text-brand-gold transition duration-300 {{ Request::routeIs('about') ? 'text-brand-gold font-semibold' : '' }}">About Us</a>
                <a href="{{ route('services') }}" class="hover:text-brand-gold transition duration-300 {{ Request::routeIs('services') ? 'text-brand-gold font-semibold' : '' }}">Our Services</a>
                <a href="{{ route('rooms.index') }}" class="hover:text-brand-gold transition duration-300 {{ Request::routeIs('rooms.*') ? 'text-brand-gold font-semibold' : '' }}">Rooms</a>
            </nav>
            
            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @auth
                    @role('admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-brand-gold hover:text-brand-green-dark font-semibold transition duration-300 mr-2">
                            <i class="fa-solid fa-shield-halved mr-1"></i> Admin Panel
                        </a>
                    @endrole
                    <a href="{{ route('dashboard') }}" class="hidden sm:inline-block text-brand-green-dark hover:text-brand-gold font-medium transition duration-300">
                        <i class="fa-solid fa-circle-user mr-1"></i> {{ Auth::user()->name }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-brand-green text-white px-5 py-2 rounded-lg font-medium hover:bg-brand-green-dark transition duration-300 text-sm shadow-md">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-brand-green-dark hover:text-brand-gold font-medium transition duration-300 text-sm">Login</a>
                    <a href="{{ route('register') }}" class="bg-brand-green text-white px-5 py-2 rounded-lg font-medium hover:bg-brand-green-dark transition duration-300 text-sm shadow-md">
                        Register
                    </a>
                @endauth
                
                <!-- Mobile Navigation Toggle -->
                <button id="mobile-menu-toggle" class="md:hidden text-brand-green-dark focus:outline-none">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-brand-cream border-t border-brand-gold/10 px-6 py-4 flex flex-col gap-4 text-brand-green-dark font-medium">
            <a href="{{ route('home') }}" class="hover:text-brand-gold py-1 {{ Request::routeIs('home') ? 'text-brand-gold' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="hover:text-brand-gold py-1 {{ Request::routeIs('about') ? 'text-brand-gold' : '' }}">About Us</a>
            <a href="{{ route('services') }}" class="hover:text-brand-gold py-1 {{ Request::routeIs('services') ? 'text-brand-gold' : '' }}">Our Services</a>
            <a href="{{ route('rooms.index') }}" class="hover:text-brand-gold py-1 {{ Request::routeIs('rooms.*') ? 'text-brand-gold' : '' }}">Rooms</a>
            @auth
                @role('admin')
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-gold py-1 border-t border-brand-gold/10 pt-3 text-brand-gold">
                        <i class="fa-solid fa-shield-halved mr-1"></i> Admin Panel
                    </a>
                @endrole
                <a href="{{ route('dashboard') }}" class="hover:text-brand-gold py-1 @role('admin') border-0 @else border-t border-brand-gold/10 pt-3 @endrole">
                    <i class="fa-solid fa-circle-user mr-1"></i> Dashboard ({{ Auth::user()->name }})
                </a>
            @endauth
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-brand-green-dark text-white pt-16 pb-8 border-t border-brand-gold/20">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <!-- Col 1: About Homestay -->
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="font-serif font-bold text-2xl tracking-wide text-white flex items-center gap-2">
                    <i class="fa-solid fa-hotel text-brand-gold"></i>
                    <span>MANANGEL HOMESTAY</span>
                </a>
                <p class="text-sm text-slate-300 leading-relaxed font-light mt-2">
                    Menyediakan akomodasi penginapan berkelas dengan sentuhan hangat khas keluarga Indonesia. Kami hadir untuk memberikan kenyamanan tinggal selayaknya rumah sendiri dengan desain modern dan fasilitas terbaik.
                </p>
                <!-- Social Media Links -->
                <div class="flex gap-4 mt-4">
                    <a href="#" class="w-8 h-8 rounded-full border border-brand-gold/30 flex items-center justify-center text-slate-300 hover:text-brand-gold hover:border-brand-gold transition duration-300"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full border border-brand-gold/30 flex items-center justify-center text-slate-300 hover:text-brand-gold hover:border-brand-gold transition duration-300"><i class="fa-brands fa-instagram text-sm"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full border border-brand-gold/30 flex items-center justify-center text-slate-300 hover:text-brand-gold hover:border-brand-gold transition duration-300"><i class="fa-brands fa-x-twitter text-sm"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full border border-brand-gold/30 flex items-center justify-center text-slate-300 hover:text-brand-gold hover:border-brand-gold transition duration-300"><i class="fa-brands fa-youtube text-sm"></i></a>
                </div>
            </div>
            
            <!-- Col 2: Quick Links -->
            <div>
                <h4 class="font-serif font-semibold text-lg text-brand-gold mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-brand-gold">
                    Quick Links
                </h4>
                <ul class="flex flex-col gap-3 text-sm text-slate-300 font-light">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Our Services</a></li>
                    <li><a href="{{ route('rooms.index') }}" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Rooms</a></li>
                </ul>
            </div>
            
            <!-- Col 3: Site Links -->
            <div>
                <h4 class="font-serif font-semibold text-lg text-brand-gold mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-brand-gold">
                    Site Links
                </h4>
                <ul class="flex flex-col gap-3 text-sm text-slate-300 font-light">
                    <li><a href="#" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Terms & Conditions</a></li>
                    <li><a href="#" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> FAQs</a></li>
                    <li><a href="#" class="hover:text-brand-gold transition duration-300"><i class="fa-solid fa-chevron-right text-xs text-brand-gold/60 mr-2"></i> Blog</a></li>
                </ul>
            </div>
            
            <!-- Col 4: Contact Info -->
            <div>
                <h4 class="font-serif font-semibold text-lg text-brand-gold mb-6 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-brand-gold">
                    Tetap bersama kami!
                </h4>
                <ul class="flex flex-col gap-4 text-sm text-slate-300 font-light">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-brand-gold mt-1 text-base"></i>
                        <span>Jl. Puncak Indah Raya No. 45, Jakarta Selatan, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-brand-gold text-base"></i>
                        <a href="mailto:info@manangelhomestay.com" class="hover:text-brand-gold transition duration-300">info@manangelhomestay.com</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-brand-gold text-base"></i>
                        <a href="tel:+628123456789" class="hover:text-brand-gold transition duration-300">+62 812-3456-789</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Divider -->
        <div class="max-w-7xl mx-auto px-6 border-t border-slate-700/50 pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 font-light gap-4">
            <p>Copyright &copy; {{ date('Y') }} Manangel Homestay. All rights reserved.</p>
            <p>Dibuat untuk tugas IMK - Universitas Indonesia</p>
        </div>
    </footer>

    <!-- Booking Modal -->
    <div id="booking-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border border-brand-gold/15 transform scale-95 transition-transform duration-300">
            <!-- Header -->
            <div class="bg-brand-green-dark text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <h3 class="font-serif font-bold text-lg">Pesan Kamar</h3>
                    <p id="modal-room-name" class="text-xs text-slate-300 font-light mt-0.5">Tipe Kamar</p>
                </div>
                <button type="button" onclick="closeBookingModal()" class="text-slate-300 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <!-- Form -->
            <form id="modal-booking-form" action="{{ route('booking.confirm') }}" method="POST" class="p-6 flex flex-col gap-4">
                @csrf
                <input type="hidden" name="room_id" id="modal-room-id">
                
                <!-- Check-in Date -->
                <div class="flex flex-col gap-1">
                    <label for="modal-check-in" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Tanggal Check-In</label>
                    <input type="date" name="check_in" id="modal-check-in" required min="{{ now()->format('Y-m-d') }}" value="{{ now()->format('Y-m-d') }}"
                           class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                </div>

                <!-- Durasi & Jumlah Tamu (Grid) -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Nights -->
                    <div class="flex flex-col gap-1">
                        <label for="modal-nights" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Durasi (Malam)</label>
                        <input type="number" name="nights" id="modal-nights" required min="1" value="1"
                               class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                    </div>

                    <!-- Guests -->
                    <div class="flex flex-col gap-1">
                        <label for="modal-guest-count" class="text-[10px] tracking-wider uppercase text-slate-400 font-bold">Jumlah Tamu</label>
                        <input type="number" name="guest_count" id="modal-guest-count" required min="1" value="1"
                               class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-xs text-slate-600 focus:outline-none focus:border-brand-gold">
                    </div>
                </div>

                <!-- Dynamic Preview Card -->
                <div class="bg-brand-cream-accent/50 border border-brand-gold/10 rounded-xl p-4 mt-2">
                    <div class="flex justify-between items-center text-xs text-slate-500 mb-1.5">
                        <span>Check-out</span>
                        <span id="modal-checkout-date" class="font-medium text-brand-green-dark">-</span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-500 mb-2">
                        <span>Rincian Harga</span>
                        <span class="text-brand-green-dark"><span id="modal-price-display">Rp 0</span> x <span id="modal-nights-display">1</span> malam</span>
                    </div>
                    <div class="border-t border-slate-100 my-2"></div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="font-serif font-bold text-brand-green-dark">Total Estimasi</span>
                        <span id="modal-total-display" class="font-serif font-bold text-brand-gold text-base">Rp 0</span>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="submit" class="w-full bg-brand-green hover:bg-brand-green-dark text-white font-medium py-3 rounded-lg transition duration-300 shadow-md text-xs mt-2 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Lanjutkan Pembayaran</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Reusable Modal Script -->
    <script>
        let currentRoomPrice = 0;
        let currentRoomCapacity = 1;

        function openBookingModal(roomId, roomName, roomPrice, roomCapacity, defaultCheckIn = '', defaultNights = 1, defaultGuests = 1) {
            const modal = document.getElementById('booking-modal');
            const content = modal.querySelector('div');
            
            document.getElementById('modal-room-id').value = roomId;
            document.getElementById('modal-room-name').innerText = roomName;
            
            currentRoomPrice = parseFloat(roomPrice);
            currentRoomCapacity = parseInt(roomCapacity);
            
            if (defaultCheckIn) {
                document.getElementById('modal-check-in').value = defaultCheckIn;
            }
            if (defaultNights) {
                document.getElementById('modal-nights').value = defaultNights;
            }
            if (defaultGuests) {
                document.getElementById('modal-guest-count').value = defaultGuests;
            }
            
            // Set guest input limits
            const guestInput = document.getElementById('modal-guest-count');
            guestInput.max = currentRoomCapacity;
            if (parseInt(guestInput.value) > currentRoomCapacity) {
                guestInput.value = currentRoomCapacity;
            }
            
            // Show price display
            document.getElementById('modal-price-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(currentRoomPrice);

            // Display modal
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('opacity-100');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
            
            updateBookingDetails();
        }

        function closeBookingModal() {
            const modal = document.getElementById('booking-modal');
            const content = modal.querySelector('div');
            
            modal.classList.remove('opacity-100');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function updateBookingDetails() {
            const checkInInput = document.getElementById('modal-check-in').value;
            const nightsInput = parseInt(document.getElementById('modal-nights').value) || 1;
            
            if (checkInInput) {
                const checkInDate = new Date(checkInInput);
                const checkOutDate = new Date(checkInDate);
                checkOutDate.setDate(checkInDate.getDate() + nightsInput);
                
                // Format check-out date (e.g. 25 Mei 2026)
                const options = { day: 'numeric', month: 'long', year: 'numeric' };
                document.getElementById('modal-checkout-date').innerText = checkOutDate.toLocaleDateString('id-ID', options);
            }
            
            // Update nights display
            document.getElementById('modal-nights-display').innerText = nightsInput;
            
            // Calculate total price
            const totalPrice = currentRoomPrice * nightsInput;
            document.getElementById('modal-total-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const checkInEl = document.getElementById('modal-check-in');
            const nightsEl = document.getElementById('modal-nights');
            const guestEl = document.getElementById('modal-guest-count');
            
            if (checkInEl && nightsEl) {
                checkInEl.addEventListener('change', updateBookingDetails);
                nightsEl.addEventListener('input', updateBookingDetails);
                nightsEl.addEventListener('change', updateBookingDetails);
            }

            if (guestEl) {
                guestEl.addEventListener('change', function() {
                    let val = parseInt(guestEl.value) || 1;
                    if (val < 1) guestEl.value = 1;
                    if (val > currentRoomCapacity) guestEl.value = currentRoomCapacity;
                });
            }
            
            // Close modal when clicking outside content
            const modal = document.getElementById('booking-modal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeBookingModal();
                    }
                });
            }
        });
    </script>

    <!-- Mobile Menu Script Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            
            if (toggle && menu) {
                toggle.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                    const icon = toggle.querySelector('i');
                    if (menu.classList.contains('hidden')) {
                        icon.className = 'fa-solid fa-bars text-2xl';
                    } else {
                        icon.className = 'fa-solid fa-xmark text-2xl';
                    }
                });
            }
        });
    </script>
</body>
</html>
