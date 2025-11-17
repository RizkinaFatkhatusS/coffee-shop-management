<x-app-layout>
    <x-slot name="header"></x-slot>

    {{-- BACKGROUND ABU DIGANTI COKLAT MUDA --}}
    <div class="p-6 bg-[#f4ede6] min-h-screen">

        {{-- WELCOME CARD (GRADASI COKLAT TUA) --}}
        <div class="max-w-4xl mx-auto bg-gradient-to-r from-[#4e3620] to-[#6b4f3f] text-white p-6 rounded-lg shadow-xl mb-8">
            <h2 class="text-2xl font-bold mb-1">SELAMAT DATANG KEMBALI, {{ Auth::user()->name ?? 'Pengguna' }}!</h2>
            <p class="text-sm text-[#5c4033]">Senang melihat Anda kembali. Jelajahi menu kami dan nikmati kopi spesial hari ini.</p>
        </div>

        <div class="max-w-4xl mx-auto text-[#5c4033]">

            {{-- PROMO & STATUS --}}
            <div class="flex flex-col md:flex-row gap-6 mb-8">

                {{-- PROMO CARD (COKLAT TUA) --}}
                <div class="flex-1 bg-gradient-to-r from-[#6b4f3f] to-[#4e3620] p-6 rounded-lg shadow-lg text-[#f5e9dc]">
                    <h3 class="font-bold text-sm text-[#d7b89a] mb-1 uppercase">PROMO SPESIAL HARI INI</h3>
                    <h4 class="text-xl font-extrabold mb-3">DAPATKAN DISKON 20% UNTUK SEMUA BLEND BARU</h4>
                    <div class="flex gap-3">
                        <a href="{{ url('menu') }}" class="bg-[#d7b89a] text-[#4e3620] font-semibold px-4 py-2 rounded-lg text-sm">Lihat Menu</a>
                    </div>
                </div>

                {{-- STATUS PESANAN (COKLAT SOFT) --}}
                <div class="w-full md:w-64 bg-[#fffaf5] p-4 rounded-lg shadow-lg flex flex-col justify-between border border-[#e5d3c2]">
                    <div>
                        <h5 class="text-[#6b4f3f] text-sm">Status Pesanan:</h5>
                        <p class="text-3xl font-bold text-[#4e3620]">{{ $orderCount ?? 0 }}</p>
                        <p class="text-sm text-[#5c4033]">Pesanan Aktif</p>
                    </div>
                    
                    <a href="{{ route('orders.history') }}"
                        class="mt-4 w-full text-center text-[#4e3620] hover:text-[#6b4f3f] font-semibold text-sm">
                        Lacak Pesanan Anda →
                    </a>
                </div>

            </div>

            {{-- AKSES CEPAT --}}
            <h3 class="text-xl font-bold text-[#4e3620] mb-4">Akses Cepat</h3>
            <div class="flex flex-wrap justify-between gap-4 mb-10">
                
                <a href="{{ url('cart') }}"
                    class="flex-1 min-w-[120px] bg-white p-4 rounded-lg shadow text-center border-t-4 border-[#d7b89a] hover:shadow-lg transition">
                    <i class="fas fa-shopping-basket text-2xl text-[#6b4f3f] mb-1"></i>
                    <p class="text-xs text-[#5c4033]">Keranjang Anda</p>
                </a>
            
                <a href="{{ url('contact') }}"
                    class="flex-1 min-w-[120px] bg-white p-4 rounded-lg shadow text-center border-t-4 border-[#b08a6a] hover:shadow-lg transition">
                    <i class="fas fa-envelope text-2xl text-[#6b4f3f] mb-1"></i>
                    <p class="text-xs text-[#5c4033]">Hubungi Kami</p>
                </a>
            
                <a href="{{ url('about') }}"
                    class="flex-1 min-w-[120px] bg-white p-4 rounded-lg shadow text-center border-t-4 border-[#4e3620] hover:shadow-lg transition">
                    <i class="fas fa-info-circle text-2xl text-[#6b4f3f] mb-1"></i>
                    <p class="text-xs text-[#5c4033]">Tentang Kami</p>
                </a>
            
            </div>

            {{-- MENU DISKON --}}
            <h3 class="text-xl font-bold text-[#4e3620] mb-4">Menu Diskon Spesial (20% Off)</h3>

            @if($products->isEmpty())
            <p class="text-gray-700 text-center text-lg">Tidak ada produk tersedia.</p>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach ($products as $product)
                <div class="bg-white rounded-xl shadow-xl flex flex-col transition hover:shadow-2xl border border-[#decfbe] overflow-hidden">

                    {{-- GAMBAR PRODUK --}}
                    <div class="h-32 bg-[#f2e8df] flex items-center justify-center relative">
                        <img src="{{ asset('storage/' . ($product->image_path ?? 'images/placeholder-coffee.png')) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover">
                        <span class="absolute top-2 left-2 text-xs font-semibold text-[#4e3620] bg-[#d7b89a] px-2 py-1 rounded-full shadow-md">BLEND BARU</span>
                    </div>

                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-[#4e3620]">{{ $product->name }}</h3>

                        <div class="flex justify-between items-center mt-1 mb-3">
                            <p class="text-md font-semibold text-[#6b4f3f]">
                                Rp {{ number_format($product->price * 0.8, 0, ',', '.') }}
                            </p>

                            <div class="text-right">
                                <p class="text-xs text-red-500 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <span class="text-xs font-bold text-white bg-[#4e3620] px-2 py-0.5 rounded-full">20% OFF</span>
                            </div>
                        </div>

                        <p class="text-xs text-[#5c4033] mb-4">Stok: {{ $product->stock }}</p>

                        @if($product->stock > 0)
                        <form action="{{ route('products.order', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="quantity" value="1">

                            <button type="submit"
                                class="w-full bg-[#b08a6a] hover:bg-[#a47c5b] text-white font-bold py-2 rounded-lg shadow transition"
                                onclick="event.preventDefault(); this.closest('form').submit(); window.location='{{ url('menu') }}';">
                                Pesan Sekarang
                            </button>
                        </form>
                        @else
                        <button disabled class="mt-auto w-full bg-gray-300 text-gray-600 font-bold py-2 rounded-lg">
                            Habis
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach

            </div>
            @endif

        </div>
    </div>
</x-app-layout>