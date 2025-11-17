<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#d2b48c] flex items-center tracking-tight">
            <svg class="w-8 h-8 mr-3 text-[#a1866f]" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Riwayat Transaksi Anda
        </h2>
    </x-slot>

    <!-- Background gradasi coklat -->
    <div class="py-10 min-h-screen" style="background: linear-gradient(180deg, #5c4033, #d2b48c);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($orders->isEmpty())
                <div class="bg-[#5c4033] text-[#d2b48c] p-12 rounded-2xl text-center shadow-2xl border border-[#a1866f]">
                    <svg class="mx-auto w-16 h-16 text-[#d2b48c] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p class="text-xl font-semibold">Belum ada transaksi</p>
                    <p class="text-[#a1866f] mt-2">Semua riwayat pesanan Anda akan muncul di sini. Mulai belanja sekarang!</p>
                </div>
            @else
                {{-- Grid layout: dua card sejajar --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($orders as $order)
                        @php
                            $status = $order->status;
                            $translatedStatus = '';
                            $statusClasses = '';

                            switch ($status) {
                                case 'Processing':
                                    $translatedStatus = 'Diproses';
                                    $statusClasses = 'bg-[#d2b48c]/30 text-[#5c4033]';
                                    break;
                                case 'Completed':
                                    $translatedStatus = 'Selesai';
                                    $statusClasses = 'bg-[#d2b48c]/30 text-[#5c4033]';
                                    break;
                                case 'Canceled':
                                    $translatedStatus = 'Dibatalkan';
                                    $statusClasses = 'bg-red-600/30 text-red-300';
                                    break;
                                case 'Pending':
                                default:
                                    $translatedStatus = 'Menunggu Pembayaran';
                                    $statusClasses = 'bg-[#a1866f]/30 text-[#5c4033]';
                                    break;
                            }
                        @endphp

                        <div class="bg-[#fffaf0] p-5 rounded-2xl shadow-md border border-[#d2b48c] hover:shadow-lg hover:border-[#a1866f] transition duration-300 transform hover:-translate-y-1">
                            <div class="flex flex-col space-y-2">
                                {{-- Detail Produk --}}
                                @foreach($order->details as $detail)
                                    @php
                                        $productName = $detail->product?->name ?? 'Produk Dihapus';
                                        $quantity = $detail->quantity;
                                        $price = $detail->price;
                                        $productImage = $detail->product?->image_path ?? null;
                                    @endphp
                                    <div class="flex items-center space-x-3">
                                        <div class="w-16 h-16 rounded-lg overflow-hidden border border-[#d2b48c] flex-shrink-0">
                                            @if($productImage)
                                                <img src="{{ asset('storage/' . $productImage) }}" alt="{{ $productName }}" class="w-full h-full object-cover" />
                                            @else
                                                <div class="bg-[#a1866f] w-full h-full flex items-center justify-center text-white">☕</div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-lg font-bold text-[#5c4033] tracking-tight leading-snug">{{ $productName }}</p>
                                            <p class="text-sm text-[#a1866f] mt-1">
                                                {{ $quantity }} x Rp {{ number_format($price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Total --}}
                                <div class="text-right mt-3">
                                    <p class="text-sm text-[#a1866f] mb-0.5">Total Bayar</p>
                                    <p class="text-xl font-extrabold text-[#5c4033]">
                                        Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Footer Card --}}
                            <div class="mt-4 pt-4 border-t border-[#d2b48c]/50 flex justify-between items-center">
                                <p class="text-xs text-[#a1866f]">
                                    Transaksi pada: {{ $order->created_at->format('d M Y') }} 
                                    <span class="ml-1 text-[#5c4033]">{{ $order->created_at->format('H:i') }} WIB</span>
                                </p>
                                <span class="{{ $statusClasses }} text-xs font-semibold px-2 py-0.5 rounded-lg">
                                    {{ $translatedStatus }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-10">
                <a href="{{ route('user.dashboard') }}" 
                    class="inline-flex items-center px-6 py-3 bg-[#d2b48c] text-[#5c4033] font-bold rounded-xl shadow-lg hover:bg-[#a1866f] transition transform hover:scale-[1.02] text-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>