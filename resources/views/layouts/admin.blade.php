<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CaffeCuty - Admin Panel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="font-sans antialiased bg-gray-50">

    {{-- Mulai Navigasi --}}
    <nav class="bg-gradient-to-r from-[#b19470] via-[#d8c4a3] to-[#f4ede2] border-b border-yellow-700 shadow-lg fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                {{-- Kiri: Logo --}}
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <span class="text-xl font-bold text-yellow-700">
                            <i class="fas fa-coffee mr-2"></i> BLEANDLAB COFFE
                        </span>
                    </div>
                </div>

                {{-- Tengah: Menu --}}
                <div class="hidden sm:flex sm:space-x-6 items-center mx-auto">
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-2 py-1 rounded-md text-sm font-medium text-black hover:text-yellow-700 @if(request()->routeIs('admin.dashboard')) text-yellow-700 border-b-2 border-yellow-700 @endif">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                        class="px-2 py-1 rounded-md text-sm font-medium text-black hover:text-yellow-700 @if(request()->routeIs('admin.products.*')) text-yellow-700 border-b-2 border-yellow-700 @endif">
                        Produk & Stok
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="px-2 py-1 rounded-md text-sm font-medium text-black hover:text-yellow-700 @if(request()->routeIs('admin.orders.*')) text-yellow-700 border-b-2 border-yellow-700 @endif">
                        Keranjang Masuk
                    </a>

                    <a href="{{ route('admin.contacts.index') }}"
                        class="px-2 py-1 rounded-md text-sm font-medium text-black hover:text-yellow-700 @if(request()->routeIs('admin.contacts.*')) text-yellow-700 border-b-2 border-yellow-700 @endif">
                        Pesan Kontak
                    </a>
                </div>

                {{-- Kanan: User & Logout --}}
                <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-4">
                    <span class="text-sm font-medium text-black">
                        Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 shadow-md">
                            Logout
                        </button>
                    </form>
                </div>

                {{-- Mobile Menu --}}
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button"
                        class="inline-flex items-center justify-center p-2 rounded-md text-black hover:text-yellow-700 hover:bg-gray-200 focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>

            </div>
        </div>
    </nav>
    {{-- Akhir Navigasi --}}

    <div class="pt-16"></div>

    <main class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

</body>

</html>