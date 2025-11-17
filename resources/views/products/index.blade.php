@extends('layouts.admin')

@section('content')
    <div class="bg-white p-6 md:p-10 rounded-3xl shadow-2xl border border-gray-50 min-h-[80vh]">

        {{-- Header produk (judul modern dengan aksen) --}}
        <h1 class="text-3xl sm:text-4xl font-black text-stone-900 mb-4 border-b-4 border-yellow-500 pb-3 inline-block">
            <i class="fas fa-cubes mr-3 text-yellow-500"></i> Kelola Produk & Stok
        </h1>

        {{-- Tombol Tambah Produk Baru (DIREVISI: Soft Brown Gradient) --}}
        <div class="mb-10">
            <a href="{{ route('admin.products.create') }}"
                class="bg-gradient-to-r from-stone-400 to-stone-500 text-white font-extrabold px-8 py-3 rounded-full shadow-2xl transition duration-300 transform hover:scale-[1.03] inline-flex items-center ring-4 ring-stone-200/50 hover:from-stone-500 hover:to-stone-600">
                <i class="fas fa-plus mr-2 text-lg"></i> Tambah Produk Baru
            </a>
        </div>

        {{-- Area Tabel Produk --}}
        <div class="overflow-x-auto shadow-2xl rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                {{-- Table Header (Premium Dark Brown Gradient Look) --}}
                <thead>
                    <tr
                        class="bg-gradient-to-r from-stone-800 to-stone-700 text-white text-left text-xs uppercase font-extrabold tracking-wider">
                        <th class="px-6 py-4 rounded-tl-xl">Gambar</th>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                {{-- Table Body --}}
                <tbody class="bg-white divide-y divide-gray-100 text-gray-800">
                    @forelse($products as $product)
                        <tr class="hover:bg-yellow-50 transition duration-150 group">
                            {{-- Kolom Gambar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="{{ asset('storage/' . ($product->image_path ?? 'images/placeholder-coffee.png')) }}"
                                    alt="{{ $product->name }}"
                                    class="w-16 h-16 object-cover rounded-xl border-2 border-gray-200 transition group-hover:border-yellow-400 group-hover:shadow-md">
                            </td>
                            <td class="px-6 py-4 font-semibold text-base whitespace-normal max-w-xs text-gray-800">
                                {{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm font-mono whitespace-nowrap">
                                <span
                                    class="text-green-700 font-bold text-base">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-lg font-mono whitespace-nowrap text-center">
                                {{ $product->stock }}</td>

                            {{-- Kolom Status Stok (Badge Premium yang Lebih Besar) --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @php
                                    $stock = $product->stock ?? 0;

                                    // Menggunakan match untuk kode yang lebih bersih (membutuhkan PHP 8.0+)
                                    $status_class = match (true) {
                                        $stock > 10 => 'bg-emerald-500 text-white shadow-xl shadow-emerald-300/50',
                                        $stock > 0 => 'bg-amber-400 text-white shadow-xl shadow-amber-300/50',
                                        default => 'bg-rose-500 text-white shadow-xl shadow-rose-300/50',
                                    };
                                    $status_text = match (true) {
                                        $stock > 10 => 'Tersedia',
                                        $stock > 0 => 'Hampir Habis',
                                        default => 'Habis',
                                    };
                                @endphp
                                <span
                                    class="px-5 py-2 inline-flex text-xs leading-5 font-bold uppercase rounded-full {{ $status_class }}">
                                    {{ $status_text }}
                                </span>
                            </td>

                            {{-- Kolom Aksi (Tombol Ikon dengan Rounded Corner yang Jelas) --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap space-x-2">
                                {{-- Edit Button --}}
                                <a href="{{ route('admin.products.edit', $product) }}"
                                    class="p-2.5 bg-blue-500/90 text-white rounded-lg hover:bg-blue-600 transition duration-200 shadow-lg transform hover:scale-110"
                                    title="Edit Produk">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                {{-- Delete Button (with Confirmation) --}}
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}? Aksi ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2.5 bg-red-500/90 text-white rounded-lg hover:bg-red-600 transition duration-200 shadow-lg transform hover:scale-110"
                                        title="Hapus Produk">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-12 bg-gray-50 border-t">
                                <i class="fas fa-box-open text-4xl mb-3 text-yellow-500"></i><br>
                                <p class="text-lg font-semibold">Belum ada produk yang terdaftar.</p>
                                <p class="text-sm">Silakan klik tombol **Tambah Produk Baru** untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-10">
            <a href="{{ route('admin.dashboard') }}"
                class="bg-gray-700 hover:bg-gray-800 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition inline-flex items-center transform hover:scale-[1.01]">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection