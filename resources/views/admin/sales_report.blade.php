@extends('layouts.admin')

@section('content')
    <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">

        <!-- HEADER DENGAN TOMBOL EXPORT -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 border-b-2 border-stone-300 pb-3">
            <h1 class="text-3xl font-extrabold text-stone-800 mb-4 sm:mb-0">Laporan Penjualan</h1>

            <div class="flex flex-wrap gap-3">
                {{-- TOMBOL EXPORT KE EXCEL (tetap di atas) --}}
                <a href="{{ route('admin.reports.sales.export') }}"
                    class="bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2 px-5 rounded-xl flex items-center shadow-md transition duration-150 text-sm whitespace-nowrap">
                    <!-- Icon: Download/Export -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                    Export ke Excel
                </a>
            </div>
        </div>
        <!-- AKHIR HEADER -->

        {{-- CARD UTAMA LAPORAN --}}
        <div class="bg-white p-6 rounded-2xl shadow-xl border border-stone-100">
            <h2 class="text-xl font-bold text-stone-700 mb-6">Daftar Pesanan Selesai</h2>

            <div class="overflow-x-auto rounded-xl border border-stone-200">
                <table class="min-w-full divide-y divide-stone-200">
                    {{-- THEAD: Coklat Muda Hangat --}}
                    <thead class="bg-amber-100">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-bold text-stone-800 uppercase tracking-wider rounded-tl-xl">
                                Order ID
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-bold text-stone-800 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-bold text-stone-800 uppercase tracking-wider">
                                Pelanggan
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-bold text-stone-800 uppercase tracking-wider">
                                Total Pembayaran
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-bold text-stone-800 uppercase tracking-wider rounded-tr-xl">
                                Status
                            </th>
                        </tr>
                    </thead>
                    {{-- TBODY: Warna Putih dengan Hover Coklat Muda --}}
                    <tbody class="bg-white divide-y divide-stone-100">
                        @forelse ($completedOrders as $order)
                            <tr class="hover:bg-amber-50 transition duration-100">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-stone-900">
                                    #{{ $order->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-600">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-600">
                                    {{ $order->user->name ?? 'Pengguna Dihapus' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-stone-900 font-extrabold">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 shadow-sm">
                                        {{ $order->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-stone-500 italic">
                                    Belum ada pesanan yang berstatus Selesai (Completed) untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $completedOrders->links() }}
            </div>
        </div>

        {{-- TOMBOL KEMBALI KE DASHBOARD (DIPINDAH KE BAWAH CARD) --}}
        <div class="mt-8 flex justify-end">
            <a href="{{ route('admin.dashboard') }}"
                class="bg-stone-700 hover:bg-stone-800 text-white font-semibold py-2 px-5 rounded-xl flex items-center shadow-lg transition duration-150 text-sm">
                <!-- Icon: Kembali/Arah Kiri -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
        {{-- AKHIR TOMBOL KEMBALI --}}
    </div>


@endsection