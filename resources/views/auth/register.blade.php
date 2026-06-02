@extends('layouts.app')

@section('title', 'Daftar Akun - Manangel Homestay')

@section('content')
<div class="min-h-[calc(100vh-76px-320px)] flex flex-col md:flex-row bg-brand-green-dark">
    <!-- Left Panel: Form (Forest Green background) -->
    <div class="w-full md:w-5/12 flex flex-col justify-center px-8 py-16 md:px-16 text-white bg-brand-green-dark">
        <div class="max-w-md mx-auto w-full">
            <h2 class="font-serif font-bold text-3xl md:text-4xl mb-2 text-white">Register</h2>
            <p class="text-slate-300 font-light text-sm mb-8">Buat akun Anda untuk mulai melakukan pemesanan homestay.</p>

            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-6">
                @csrf
                
                <!-- Name -->
                <div class="flex flex-col gap-2">
                    <label for="name" class="text-xs tracking-wider uppercase text-slate-300 font-medium">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Tuliskan nama lengkap Anda" required
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition duration-300 text-sm">
                </div>

                <!-- Email Address -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-xs tracking-wider uppercase text-slate-300 font-medium">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Tuliskan email Anda" required
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition duration-300 text-sm">
                </div>
                
                <!-- Password -->
                <div class="flex flex-col gap-2">
                    <label for="password" class="text-xs tracking-wider uppercase text-slate-300 font-medium">Password</label>
                    <input type="password" name="password" id="password" placeholder="Buat password minimal 6 karakter" required
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition duration-300 text-sm">
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-start gap-2">
                    <input type="checkbox" id="terms" required class="rounded bg-white/10 border-white/20 text-brand-gold focus:ring-0 focus:ring-offset-0 cursor-pointer mt-1">
                    <label for="terms" class="text-xs text-slate-300 select-none cursor-pointer leading-tight">Saya menyetujui Ketentuan Layanan & Kebijakan Privasi Manangel Homestay.</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="bg-brand-green hover:bg-brand-green/80 text-white font-medium py-3 rounded-lg transition duration-300 mt-2 shadow-lg border border-brand-green/50 text-sm">
                    Signup
                </button>
            </form>

            <!-- Login Link -->
            <p class="text-center text-xs text-slate-400 mt-10">
                Sudah mempunyai akun? <a href="{{ route('login') }}" class="text-brand-gold hover:underline font-medium">Masuk sekarang</a>
            </p>
        </div>
    </div>

    <!-- Right Panel: Image (Cozy Bedroom) -->
    <div class="hidden md:block md:w-7/12 bg-cover bg-center min-h-[500px]" style="background-image: url('https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1200&q=80');">
        <div class="w-full h-full bg-brand-green-dark/20 mix-blend-multiply"></div>
    </div>
</div>
@endsection
