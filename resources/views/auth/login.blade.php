<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang Kembali</h2>
        <p class="mt-2 text-sm text-gray-600">Silakan masuk untuk melanjutkan</p>
    </div>
    
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="auth-label block mb-2 text-sm">{{ __('Alamat Email') }}</label>
            <input id="email" class="auth-input block w-full" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="anda@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="auth-label block mb-2 text-sm">{{ __('Kata Sandi') }}</label>
            <input id="password" class="auth-input block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary" name="remember">
                <label for="remember_me" class="ml-2 block text-sm text-gray-900">{{ __('Ingat saya') }}</label>
            </div>

            @if (Route::has('password.request'))
                <a class="text-sm auth-link" href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif
        </div>


        <div class="flex items-center justify-center pt-4">
            <button type="submit" class="auth-button w-full py-3">
                {{ __('Masuk') }}
            </button>
        </div>

        <div class="text-center mt-6">
            <p class="text-sm text-gray-600">Belum punya akun? 
                <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a>
            </p>
        </div>
    </form>
</x-guest-layout>
