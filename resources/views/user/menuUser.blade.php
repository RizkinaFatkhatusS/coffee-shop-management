<x-app-layout>
    {{-- Memastikan ikon Font Awesome dimuat untuk ikon keranjang --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous" />
    
    {{-- Header Slot --}}
    <x-slot name="header"></x-slot>

    <div class="p-4 sm:p-6 bg-[#EFE3D4] min-h-screen"> 
        <div class="max-w-7xl mx-auto">
            
            {{-- Banner Promosi Kopi --}}
            <div class="bg-[#C9A47A] text-slate-900 p-6 sm:p-10 rounded-xl shadow-2xl mb-10 text-center relative overflow-hidden" id="keranjang-target">
                
                {{-- Efek visual --}}
                <div class="absolute inset-0 bg-black opacity-10 rounded-xl"></div>
                
                <h1 class="text-3xl sm:text-4xl font-extrabold mb-2 tracking-wider uppercase relative z-10">
                    Menu Kopi Premium Kami
                </h1>

                <p class="text-slate-800 text-base sm:text-lg relative z-10">
                    Temukan rasa kopi favorit Anda dari berbagai biji pilihan di seluruh dunia.
                </p>
                
                {{-- Tombol Aksi --}}
                <div class="mt-4 flex flex-col sm:flex-row justify-center space-y-3 sm:space-y-0 sm:space-x-4 relative z-10">
                    <a href="{{ route('user.cartUser') }}" 
                        class="bg-slate-800 hover:bg-slate-700 text-white font-bold px-6 py-2 rounded-full transition shadow-lg w-full sm:w-auto">
                        Pesan Sekarang
                    </a>
                    
                    <a href="#produk" 
                        class="border border-slate-900 text-slate-900 font-semibold px-6 py-2 rounded-full transition hover:bg-slate-900/10 w-full sm:w-auto">
                        Lihat Semua Kopi
                    </a>
                </div>
            </div>

            {{-- Filter dan Pencarian --}}
            <div class="bg-white p-4 rounded-lg shadow-md mb-8">

                {{-- FORM FILTER --}}
                <form method="GET" action="{{ route('user.menuUser') }}" 
                      class="flex flex-col md:flex-row w-full items-center gap-3">

                    {{-- SEARCH --}}
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari kopi..."
                        class="w-full md:flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm shadow-sm focus:ring-yellow-500 focus:border-yellow-500"
                    >

                    {{-- CATEGORY --}}
                    <select name="category" 
                            class="w-full md:w-52 border border-gray-300 px-3 py-2 rounded-lg text-sm shadow-sm">
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category }}" 
                                {{ request('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    {{-- BUTTON --}}
                    <button class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2 rounded-lg shadow font-semibold text-sm w-full md:w-auto">
                        Cari
                    </button>

                </form>
            </div>

            @if(empty($products) || $products->isEmpty())
                <div class="text-center py-10 bg-white rounded-lg shadow">
                    <p class="text-gray-700 text-xl">Belum ada produk kopi tersedia saat ini.</p>
                    <p class="text-gray-500 mt-2">Silakan tambahkan produk melalui Admin Panel.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col transition duration-300 hover:shadow-2xl transform hover:-translate-y-1">
                            
                            {{-- Gambar Produk --}}
                            <div class="h-48 relative">
                                <img src="{{ asset('storage/' . ($product->image_path ?? 'images/placeholder-coffee.png')) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover">

                                @if(($product->price ?? 0) > 40000)
                                    <span class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg transform rotate-2">
                                        PREMIUM
                                    </span>
                                @else
                                    <span class="absolute top-3 right-3 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg transform rotate-2">
                                        BARU
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="text-xl font-bold text-gray-900 mb-1 leading-tight">{{ $product->name }}</h3>
                                <p class="text-sm text-gray-500 mb-4">{{ $product->category }}</p>
                                
                                <div class="mt-auto pt-3 border-t border-gray-100">
                                    <p class="text-2xl font-extrabold text-slate-800 mb-4">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                    
                                    @if($product->stock > 0)
                                        <form action="{{ route('user.cartUser') }}" method="POST" class="add-to-cart-form">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            
                                            <button type="submit" 
                                                class="w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-3 rounded-lg text-sm transition shadow-md flex items-center justify-center gap-2">
                                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="w-full bg-gray-300 text-gray-600 font-bold py-3 rounded-lg text-sm cursor-not-allowed">
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Script Validasi --}}
    <script>
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', function() {
                console.log('Submit cart for product ID:', this.querySelector('input[name="product_id"]').value);
            });
        });
    </script>
</x-app-layout>