<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order; // IMPORT model Order
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // IMPORT model Auth

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $productData = $validated;

        // ✅ PERBAIKAN WAJIB
        $productData['image_path'] = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $productData['image_path'] = $imagePath;
        }

        Product::create($productData);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $productData = $validated;

        // Upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            // Simpan gambar baru
            $productData['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($productData);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy(Product $product)
    {
        // --- TAMBAHAN LOGIKA PENGHAPUSAN GAMBAR FISIK ---
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        // -----------------------------------------------

        $product->delete();

        //gunakan admin.products.index
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    //Tambahan khusus untuk user
    public function showForUser()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();

        // >>> PERUBAHAN UTAMA DIMULAI DI SINI <<<
        // Hitung pesanan yang sedang diproses atau menunggu (Pesanan Aktif)
        $orderCount = Order::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Processing'])
            ->count();

        // Kirim $orderCount ke view
        return view('dashboard-user', compact('products', 'orderCount'));
    }

    // app/Http/Controllers/ProductController.php

    public function showMenu(Request $request)
    {
        // ambil semua kategori
        $categories = Product::select('category')->distinct()->pluck('category');

        // query dasar
        $query = Product::query();

        // FILTER SEARCH
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // FILTER KATEGORI
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // ambil produk setelah filter
        $products = $query->latest()->get();

        return view('user.menuUser', compact('products', 'categories'));
    }
}
