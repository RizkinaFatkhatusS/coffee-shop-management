<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[url('/images/cafe-bg.jpg')] bg-cover bg-center">

        <!-- CARD LOGIN COKLAT -->
        <div class="bg-[#8B5A2B]/90 dark:bg-[#3a2a1c]/90 backdrop-blur-xl 
                    shadow-2xl rounded-2xl p-8 w-full max-w-md border border-amber-900/20">

            <!-- Title -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-amber-200">Daftar Akun Baru</h1>
                <p class="text-sm text-amber-100">Buat akun untuk memulai pesananmu</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-amber-100" />

                    <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus
                        class="block mt-1 w-full
                               !bg-white !text-gray-900
                               !border-gray-300 !rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:!bg-white dark:!text-gray-900 dark:!border-gray-300" />

                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-200" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-amber-100" />

                    <x-text-input id="email" type="email" name="email" :value="old('email')" required
                        class="block mt-1 w-full
                               !bg-white !text-gray-900
                               !border-gray-300 !rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:!bg-white dark:!text-gray-900 dark:!border-gray-300" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-amber-100" />

                    <x-text-input id="password" type="password" name="password" required
                        class="block mt-1 w-full
                               !bg-white !text-gray-900
                               !border-gray-300 !rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:!bg-white dark:!text-gray-900 dark:!border-gray-300" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-amber-100" />

                    <x-text-input id="password_confirmation" type="password" name="password_confirmation" required
                        class="block mt-1 w-full
                               !bg-white !text-gray-900
                               !border-gray-300 !rounded-lg
                               focus:border-amber-600 focus:ring-amber-600
                               dark:!bg-white dark:!text-gray-900 dark:!border-gray-300" />
                </div>

                <!-- Button -->
                <button
                    class="w-full bg-amber-700 hover:bg-amber-800 text-white py-2 rounded-lg shadow-lg font-semibold transition">
                    Register
                </button>
            </form>

            <!-- Login link -->
            <p class="text-center text-sm text-amber-100 mt-4">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-amber-300 hover:underline">
                    Login di sini
                </a>
            </p>

        </div>
    </div>
</x-guest-layout>