<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[url('/images/cafe-bg.jpg')] bg-cover bg-center">

        <!-- CARD LOGIN COKLAT TUA -->
        <div class="bg-[#A1795A]/90 dark:bg-[#3b2d20]/90 backdrop-blur-xl 
                    shadow-2xl rounded-2xl p-8 w-full max-w-md border border-amber-900/20">

            <!-- Logo dan Judul -->
            <div class="text-center mb-6">
                <svg width="46" height="46" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                    stroke-linejoin="round"
                    class="mx-auto mb-3 text-amber-800 dark:text-amber-400">
                    <path d="M3 8h13v9a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8z"></path>
                    <path d="M16 8h1a4 4 0 0 1 0 8h-1"></path>
                    <line x1="6" y1="1.5" x2="6" y2="4.5"></line>
                    <line x1="10" y1="1.2" x2="10" y2="4.3"></line>
                    <line x1="14" y1="1.5" x2="14" y2="4.5"></line>
                </svg>

                <h1 class="text-2xl font-bold text-amber-900 dark:text-amber-400 mt-2">
                    Selamat Datang di BeanLab Coffee
                </h1>

                <p class="text-sm text-gray-800 dark:text-gray-300">
                    Silakan login untuk memesan kopi favoritmu
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-900 dark:text-gray-300" />

                    <x-text-input id="email"
                        type="email" name="email" :value="old('email')" required autofocus
                        class="block mt-1 w-full 
                               bg-white text-gray-900
                               border border-gray-300 rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:bg-white dark:text-gray-900 dark:border-gray-300" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-gray-900 dark:text-gray-300" />

                    <x-text-input id="password"
                        type="password" name="password" required
                        class="block mt-1 w-full
                               bg-white text-gray-900
                               border border-gray-300 rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:bg-white dark:text-gray-900 dark:border-gray-300" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center">
                        <input type="checkbox"
                            class="rounded border-gray-300 text-amber-700 focus:ring-amber-600">
                        <span class="ms-2 text-sm text-gray-900 dark:text-gray-300">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-amber-700 hover:underline dark:text-amber-400">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <!-- Tombol Login -->
                <x-primary-button
                    class="w-full justify-center bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2 rounded-lg shadow-lg transition">
                    {{ __('Log in') }}
                </x-primary-button>
            </form>

            <!-- Link Register -->
            @if (Route::has('register'))
                <p class="text-center text-sm text-gray-900 dark:text-gray-300 mt-4">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-amber-800 font-semibold hover:underline dark:text-amber-400">
                        Daftar sekarang
                    </a>
                </p>
            @endif

            <!-- Tombol Icon Back -->
            <div class="mt-4 text-center">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center justify-center w-8 h-8 rounded-full
                          bg-white/30 backdrop-blur-md
                          text-amber-900 hover:text-amber-950
                          border border-amber-900/30 hover:bg-white/50
                          dark:text-amber-400 dark:border-amber-400/40 dark:hover:bg-white/20
                          transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l9-8 9 8M4 10v10h6V14h4v6h6V10" />
                    </svg>
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>