@extends('layouts.admin')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-2xl">

        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b-2 border-green-500 pb-2">
            <i class="fas fa-plus-circle mr-2 text-green-500"></i> Tambah Produk Baru
        </h1>

        {{-- Form Produk Baru. Tambahkan 'enctype' untuk upload file --}}
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- 1. Input Nama Produk --}}
            <div class="mb-5">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="name" id="name" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 transition duration-150"
                    placeholder="Contoh: Espresso Blend House">
                @error('name')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Input Harga --}}
            <div class="mb-5">
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" required min="0" step="1000"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 transition duration-150"
                    placeholder="Contoh: 35000">
                @error('price')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 3. Input Stok --}}
            <div class="mb-5">
                <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                <input type="number" name="stock" id="stock" required min="0"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 transition duration-150"
                    placeholder="Contoh: 100">
                @error('stock')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 4. Input Gambar Produk (FITUR BARU) --}}
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-camera mr-1"></i> Gambar Produk (Maks. 2MB)
                </label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                {{-- MENGHAPUS atribut 'required' agar sesuai dengan validasi 'nullable' di Controller --}}
                @error('image')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition duration-200 inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-2 rounded-lg shadow-lg transition duration-200 transform hover:scale-105 inline-flex items-center">
                    <i class="fas fa-save mr-2"></i> Simpan Produk
                </button>
            </div>
        </form>

    </div>
@endsection