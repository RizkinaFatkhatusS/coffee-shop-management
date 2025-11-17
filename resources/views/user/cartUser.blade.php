<x-app-layout>

    {{-- Memastikan ikon Font Awesome dimuat --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous" />

    <x-slot name="header"></x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <h1 class="text-4xl font-extrabold text-[#5c4033] mb-8 text-center">Keranjang Belanja Anda</h1>
            
            {{-- Pesan Sukses --}}
            @if(session('success'))
                <div class="bg-[#d2b48c]/40 border border-[#a1866f] text-[#5c4033] px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Pesan Error --}}
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                    <strong class="font-bold">Gagal!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>

                    @if(session('debug_error'))
                        <br><span class="text-xs text-gray-500">Detail: {{ session('debug_error') }}</span>
                    @endif
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Kiri --}}
                <div class="lg:col-span-2 space-y-6">

                    @php 
                        $subtotal = 0;
                        if (!empty($updatedCartItems)) {
                            foreach ($updatedCartItems as $item) {
                                $subtotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
                            }
                        }
                        $taxRate = 0.10;
                        $tax = $subtotal * $taxRate;
                        $totalAkhir = $subtotal + $tax;
                    @endphp

                    @forelse ($updatedCartItems as $item)
                        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-lg flex flex-col sm:flex-row items-center justify-between border border-[#d2b48c] transition duration-300 hover:shadow-xl">

                            <div class="flex items-center w-full sm:w-auto mb-4 sm:mb-0">
                                <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 border border-[#d2b48c]">
                                    <img src="{{ asset('storage/' . ($item['image_path'] ?? 'placeholder_path')) }}" 
                                        alt="{{ $item['name'] }}"
                                        onerror="this.onerror=null; this.src='https://placehold.co/80x80/a1866f/ffffff?text=Kopi';"
                                        class="w-full h-full object-cover">
                                </div>
                                
                                <div class="ml-4 flex-grow">
                                    <h2 class="text-xl font-bold text-[#5c4033]">{{ $item['name'] }}</h2>
                                    <p class="text-sm text-gray-500">
                                        Harga Satuan: 
                                        <span class="font-semibold text-[#5c4033]">
                                            Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            {{-- Kuantitas --}}
                            <div class="flex items-center justify-end space-x-4 w-full sm:w-auto">

                                <form action="{{ url('/cart/update') }}" method="POST" class="flex items-center space-x-2">
                                    @csrf 
                                    @method('PATCH')
                                    <input type="hidden" name="product_id" value="{{ $item['id'] ?? $item['product_id'] }}">

                                    <input type="number" name="quantity" value="{{ $item['quantity'] ?? 1 }}" min="1"
                                        class="w-16 text-center border-gray-300 rounded-lg shadow-sm focus:border-[#d2b48c] focus:ring-[#d2b48c] text-sm py-1">

                                    <button type="submit" class="text-xs bg-[#d2b48c] text-[#5c4033] hover:bg-[#cdb79e] px-2 py-1 rounded-md font-medium transition shadow-sm">
                                        Update
                                    </button>
                                </form>

                                <div class="ml-4 w-28 text-right flex-shrink-0">
                                    <p class="text-lg font-extrabold text-[#5c4033]">
                                        Rp {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 0), 0, ',', '.') }}
                                    </p>
                                </div>

                                <form action="{{ url('/cart/remove') }}" method="POST" class="ml-4">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="product_id" value="{{ $item['id'] ?? $item['product_id'] }}">
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition p-2 rounded-full hover:bg-red-50">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white p-10 rounded-xl shadow-lg text-center border-t-4 border-[#d2b48c]">
                            <i class="fas fa-shopping-cart text-6xl text-gray-400 mb-4"></i>
                            <p class="text-xl text-gray-600 font-semibold mb-4">Keranjang Anda kosong.</p>
                        </div>
                    @endforelse

                    <div class="mt-8 text-center sm:text-left">
                        <a href="{{ route('user.menuUser') }}" class="text-lg text-[#5c4033] hover:text-[#3e2e24] font-medium flex items-center justify-center sm:justify-start">
                            <i class="fas fa-chevron-left mr-2"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>

                {{-- Ringkasan --}}
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow-2xl border-t-8 border-[#d2b48c] sticky top-4 
                                max-w-sm mx-auto">

                        <h2 class="text-2xl font-extrabold text-[#5c4033] mb-5 border-b pb-3">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-lg text-gray-700">
                                <span>Subtotal Item:</span>
                                <span class="font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-lg text-gray-700 border-b pb-3">
                                <span>Pajak (10%):</span>
                                <span class="font-medium">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center text-xl font-extrabold text-[#5c4033] mb-6 border-t pt-4">
                            <span>TOTAL AKHIR:</span>
                            <span class="text-2xl font-extrabold text-[#5c4033]">Rp {{ number_format($totalAkhir, 0, ',', '.') }}</span>
                        </div>
                        
                        <form action="{{ route('orders.store') }}" method="POST">
                            @csrf

                            <h3 class="text-lg font-bold text-[#5c4033] mb-3">Metode Pembayaran</h3>

                            <div class="space-y-3 mb-6">
                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-[#f5f0eb] transition shadow-sm">
                                    <input type="radio" name="payment_method" value="transfer_bank" required class="form-radio text-[#5c4033] h-5 w-5">
                                    <span class="ml-3 font-medium text-gray-700">Transfer Bank</span>
                                </label>

                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-[#f5f0eb] transition shadow-sm">
                                    <input type="radio" name="payment_method" value="cod" class="form-radio text-[#5c4033] h-5 w-5">
                                    <span class="ml-3 font-medium text-gray-700">Cash on Delivery (COD)</span>
                                </label>

                                <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-[#f5f0eb] transition shadow-sm">
                                    <input type="radio" name="payment_method" value="ewallet" class="form-radio text-[#5c4033] h-5 w-5">
                                    <span class="ml-3 font-medium text-gray-700">E-Wallet (OVO/GoPay/Dana)</span>
                                </label>
                            </div>

                            <button type="submit" 
                                class="w-full bg-[#d2b48c] hover:bg-[#cdb79e] text-[#5c4033] font-extrabold py-3 rounded-xl shadow-xl transition disabled:opacity-50 flex items-center justify-center gap-2 text-xl"
                                @if(empty($updatedCartItems)) disabled @endif>
                                <i class="fas fa-credit-card"></i> Proses Pesanan (Checkout)
                            </button>
                        </form>

                        <p class="mt-4 text-center text-xs text-gray-500">
                            Pesanan akan masuk ke sistem Admin Anda.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>