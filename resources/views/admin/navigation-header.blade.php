{{-- File: resources/views/admin/navigation-header.blade.php --}}

<nav class="bg-gradient-to-r from-[#d2b48c] to-[#f5f5dc] border-b border-yellow-500 shadow-lg fixed w-full z-10 top-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-xl font-bold text-yellow-700">
                        <i class="fas fa-coffee mr-2"></i> BEANDLAB COFFE
                    </span>
                </div>
                
                <div class="hidden sm:ml-6 sm:flex sm:space-x-4 items-center">
                    
                    <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        Dashboard
                    </x-nav-link>
                    
                    <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                        Produk & Stok
                    </x-nav-link>
                    
                    <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                        Keranjang Masuk
                    </x-nav-link>

                    <x-nav-link :href="route('admin.contacts.index')" :active="request()->routeIs('admin.contacts.*')">
                        Pesan Kontak
                    </x-nav-link>

                </div>
            </div>

            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <span class="text-sm font-medium text-slate-800 mr-4">
                    Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}
                </span>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-1 px-3 rounded-lg transition duration-150">
                        Logout
                    </button>
                </form>
            </div>
            
            <div class="-mr-2 flex items-center sm:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
        </div>
    </div>
</nav>

<div class="pt-16"></div>