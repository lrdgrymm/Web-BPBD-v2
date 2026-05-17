<x-guest-layout>
    
    {{-- 1. HEADER LOGIN (Logo & Judul) --}}
    <div class="text-center mb-8">
        <a href="{{ url('/') }}" class="inline-block mb-4 transition-transform hover:scale-105 duration-300">
            <img src="{{ asset('aset/logo.png') }}" alt="Logo BPBD" class="h-20 w-auto mx-auto drop-shadow-md">
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Admin Panel</h2>
        <p class="text-sm text-gray-500 mt-1">Sistem Informasi BPBD Lampung Barat</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                </div>
                <x-text-input id="email" 
                    class="block w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm transition-all" 
                    type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                    placeholder="nama@bpbd.go.id" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                </div>
                <x-text-input id="password" 
                    class="block w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm transition-all"
                    type="password" name="password" required autocomplete="current-password" 
                    placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" 
                    class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 cursor-pointer" 
                    name="remember">
                <span class="ms-2 text-gray-600">{{ __('Ingat Saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-emerald-600 hover:text-emerald-700 font-medium hover:underline" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg shadow-emerald-500/30 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all transform hover:scale-[1.02]">
                MASUK SISTEM <i class="fas fa-arrow-right ml-2 mt-0.5"></i>
            </button>
        </div>
        
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-xs text-gray-400 hover:text-gray-600 transition-colors flex items-center justify-center gap-1">
                <i class="fas fa-chevron-left"></i> Kembali ke Website Utama
            </a>
        </div>

    </form>
</x-guest-layout>