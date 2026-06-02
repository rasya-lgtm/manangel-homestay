@extends('layouts.app')

@section('title', 'Login - Manangel Homestay')

@section('content')
<div class="min-h-[calc(100vh-76px-320px)] flex flex-col md:flex-row bg-brand-green-dark">
    <!-- Left Panel: Form (Forest Green background) -->
    <div class="w-full md:w-5/12 flex flex-col justify-center px-8 py-16 md:px-16 text-white bg-brand-green-dark">
        <div class="max-w-md mx-auto w-full">
            <h2 class="font-serif font-bold text-3xl md:text-4xl mb-2 text-white">Login</h2>
            <p class="text-slate-300 font-light text-sm mb-8">Selamat datang kembali! Silakan masukkan akun Anda.</p>

            @if(session('error'))
                <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-red-400"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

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
            <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-6">
                @csrf
                
                <!-- Email Address -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-xs tracking-wider uppercase text-slate-300 font-medium">Email address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Tuliskan email Anda" required
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition duration-300 text-sm">
                </div>
                
                <!-- Password -->
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="text-xs tracking-wider uppercase text-slate-300 font-medium">Password</label>
                        <a href="#" class="text-xs text-brand-gold hover:underline">Lupa password?</a>
                    </div>
                    <input type="password" name="password" id="password" placeholder="Tuliskan password Anda" required
                           class="bg-white/10 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-slate-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold transition duration-300 text-sm">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded bg-white/10 border-white/20 text-brand-gold focus:ring-0 focus:ring-offset-0 cursor-pointer">
                    <label for="remember" class="text-xs text-slate-300 select-none cursor-pointer">Ingat saya di perangkat ini</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="bg-brand-green hover:bg-brand-green/80 text-white font-medium py-3 rounded-lg transition duration-300 mt-2 shadow-lg border border-brand-green/50 text-sm">
                    Login
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-4 my-8">
                <div class="flex-grow h-px bg-white/10"></div>
                <span class="text-xs text-slate-400 font-light">atau masuk menggunakan</span>
                <div class="flex-grow h-px bg-white/10"></div>
            </div>

            <!-- Social Logins -->
            <div class="grid grid-cols-2 gap-4">
                <button type="button" class="bg-white/5 border border-white/15 hover:bg-white/10 transition duration-300 py-2.5 rounded-lg text-xs font-medium flex items-center justify-center gap-2">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google logo" class="w-4 h-4">
                    <span>Google</span>
                </button>
                <button type="button" class="bg-white/5 border border-white/15 hover:bg-white/10 transition duration-300 py-2.5 rounded-lg text-xs font-medium flex items-center justify-center gap-2">
                    <img src="https://www.svgrepo.com/show/511330/apple-black.svg" alt="Apple logo" class="w-4 h-4 invert">
                    <span>Apple</span>
                </button>
            </div>

            <!-- Sign Up Link -->
            <p class="text-center text-xs text-slate-400 mt-10">
                Belum mempunyai akun? <a href="{{ route('register') }}" class="text-brand-gold hover:underline font-medium">Daftar sekarang</a>
            </p>
        </div>
    </div>

    <!-- Right Panel: Image (Cozy Bedroom) -->
    <div class="hidden md:block md:w-7/12 bg-cover bg-center min-h-[500px]" style="background-image: url('https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1200&q=80');">
        <!-- Optional overlay to darken image and blend colors -->
        <div class="w-full h-full bg-brand-green-dark/20 mix-blend-multiply"></div>
    </div>
</div>
@endsection
