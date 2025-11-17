@extends('layouts.admin')

@section('content')

    <div class="p-4 sm:p-8 min-h-screen bg-white">

        {{-- BAGIAN HEADER UTAMA --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-4 border-b border-gray-200">

            {{-- JUDUL DASHBOARD --}}
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-4 md:mb-0">
                Dashboard Ringkasan
            </h1>

            {{-- MENU DI POJOK KIRI HEADER (Diposisikan di kanan pada breakpoint md ke atas) --}}
            {{-- Bagian menu telah dihapus sesuai permintaan. --}}
        </div>
        {{-- HAPUS MENU TAB LAMA DI SINI --}}


        {{-- BAGIAN CARD UTAMA: Minimalis, Clean, dan Beraksen Warna --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

            {{-- CARD 1: Total Produk (Aksen Indigo/Ungu) --}}
            <div
                class="relative p-6 rounded-xl bg-white text-gray-900 shadow-lg border border-gray-100 transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer">

                <div class="flex items-start justify-between mb-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">TOTAL PRODUK</h3>
                    <i class="fas fa-box-open text-xl text-indigo-500"></i>
                </div>

                <p class="text-5xl font-extrabold text-indigo-700 mb-2">
                    {{ $totalProducts ?? 0 }}
                </p>

                {{-- Status Update Section --}}
                <div class="flex items-center text-sm font-medium">
                    <i class="fas fa-arrow-up mr-1 text-green-500"></i>
                    <span class="text-green-500 font-semibold">+4.2%</span>
                    <span class="ml-2 text-gray-500">Produk Baru</span>
                </div>

                <a href="{{ route('admin.products.index') }}" class="absolute inset-0 z-10"
                    aria-label="Lihat Semua Produk"></a>
            </div>

            {{-- CARD 2: Pesanan Tertunda (Aksen Orange) --}}
            <div
                class="relative p-6 rounded-xl bg-white text-gray-900 shadow-lg border border-gray-100 transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer">

                <div class="flex items-start justify-between mb-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">PESANAN TERTUNDA</h3>
                    <i class="fas fa-exclamation-triangle text-xl text-orange-500"></i>
                </div>

                <p class="text-5xl font-extrabold text-orange-700 mb-2">
                    {{ $pendingOrders ?? 0 }}
                </p>

                {{-- Status Update Section --}}
                <div class="flex items-center text-sm font-medium">
                    <i class="fas fa-arrow-up mr-1 text-red-500"></i>
                    <span class="text-red-500 font-semibold">+1.2%</span>
                    <span class="ml-2 text-gray-500">Dari Minggu Lalu</span>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="absolute inset-0 z-10"
                    aria-label="Lihat Pesanan Tertunda"></a>
            </div>

            {{-- CARD 3: Total Penjualan (Aksen Hijau) --}}
            <div
                class="relative p-6 rounded-xl bg-white text-gray-900 shadow-lg border border-gray-100 transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer">

                <div class="flex items-start justify-between mb-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">PENJUALAN (BULAN INI)</h3>
                    <i class="fas fa-chart-line text-xl text-green-500"></i>
                </div>

                <p class="text-3xl font-extrabold text-green-700 truncate mb-2">
                    Rp{{ number_format($totalSalesMonth ?? 0, 0, ',', '.') }}
                </p>

                {{-- Status Update Section --}}
                <div class="flex items-center text-sm font-medium">
                    <i class="fas fa-arrow-up mr-1 text-green-500"></i>
                    <span class="text-green-500 font-semibold">+5.2%</span>
                    <span class="ml-2 text-gray-500">Peningkatan</span>
                </div>

                <a href="{{ route('admin.reports.sales') }}" class="absolute inset-0 z-10"
                    aria-label="Lihat Laporan Penjualan"></a>
            </div>

            {{-- CARD 4: Pesan Kontak Baru (Aksen Pink/Merah) --}}
            <div
                class="relative p-6 rounded-xl bg-white text-gray-900 shadow-lg border border-gray-100 transition duration-300 transform hover:scale-[1.01] hover:shadow-xl cursor-pointer">

                <div class="flex items-start justify-between mb-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">PESAN KONTAK BARU</h3>
                    <i class="fas fa-envelope-open-text text-xl text-pink-500"></i>
                </div>

                <p class="text-5xl font-extrabold text-pink-700 mb-2">
                    @php $unread_count = $unreadContactMessages ?? 0; @endphp
                    {{ $unread_count }}
                </p>

                {{-- Status Update Section --}}
                <div class="flex items-center text-sm font-medium">
                    <i class="fas fa-bell mr-1 text-red-500"></i>
                    <span class="text-red-500 font-semibold">+{{ $unread_count }}</span>
                    <span class="ml-2 text-gray-500">Belum Terbaca</span>
                </div>

                <a href="{{ route('admin.contacts.index') }}" class="absolute inset-0 z-10"
                    aria-label="Lihat Pesan Kontak Baru"></a>
            </div>
        </div>

        {{-- Anda bisa menambahkan sisa konten dashboard (grafik, tabel) di sini --}}


    </div>
@endsection