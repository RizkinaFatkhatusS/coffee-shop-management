<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Tampilkan halaman keranjang.
     */
    public function cart()
    {
        // Ambil item dari session keranjang
        $cartItems = session()->get('cart', []);
        $updatedCartItems = [];
        $subtotal = 0;

        // 1. Ambil data produk real-time dari database untuk setiap item di keranjang
        $productIds = array_keys($cartItems);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        // 2. Kalkulasi Total menggunakan harga real-time
        foreach ($cartItems as $id => $item) {
            $product = $products->get($id);

            // Cek apakah produk masih ada di database
            if ($product) {
                $currentPrice = $product->price;
                $quantity = $item['quantity'];

                $subtotal += $currentPrice * $quantity;

                // Perbarui item yang akan ditampilkan (untuk harga terbaru)
                $updatedCartItems[$id] = [
                    "id" => $id,
                    "name" => $product->name,
                    "quantity" => $quantity,
                    "price" => $currentPrice, // HARGA TERBARU DARI DB
                    "image_path" => $product->image_path,
                ];
            } else {
                // Produk tidak ditemukan
            }
        }

        $taxRate = 0.10; // 10%
        $tax = $subtotal * $taxRate;
        $totalAkhir = $subtotal + $tax;

        // Penting: Gunakan $updatedCartItems untuk view agar harga yang ditampilkan sesuai
        return view('user.cartUser', compact('updatedCartItems', 'subtotal', 'tax', 'totalAkhir'));
    }

    /**
     * Tambahkan item ke keranjang (Dipanggil dari halaman Menu).
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
            $cart[$product->id]['price'] = $product->price;
        } else {
            $cart[$product->id] = [
                "id" => $product->id,
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->price, // Menggunakan harga terbaru saat ini
                "image_path" => $product->image_path,
            ];
        }

        session()->put('cart', $cart);

        // --- PERBAIKAN: Mengalihkan langsung ke halaman Keranjang ---
        // Asumsi rute untuk keranjang adalah 'user.cartUser'
        return redirect()->route('user.cartUser')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * UPDATE kuantitas item di keranjang.
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        $newQuantity = $request->quantity;

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $newQuantity;

            $product = Product::find($productId);
            if ($product) {
                $cart[$productId]['price'] = $product->price;
            }

            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Kuantitas keranjang berhasil diperbarui.');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function removeCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        $productId = $request->product_id;

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang.');
    }


    /**
     * Simpan order baru dari Keranjang (Checkout) - Logika Utama
     */
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:transfer_bank,cod,ewallet',
        ]);

        $cart = session()->get('cart');

        if (empty($cart)) {
            return redirect()->route('user.cartUser')->with('error', 'Keranjang Anda kosong. Tidak ada yang diproses.');
        }

        $userId = Auth::id();
        $paymentMethod = $request->payment_method;
        $subtotal = 0;

        $validatedCartDetails = [];

        // 1. Hitung Subtotal dan validasi stok awal
        foreach ($cart as $id => $item) {
            $product = Product::find($id);

            if (!$product || $product->stock < $item['quantity']) {
                session()->forget('cart');
                return redirect()->route('user.cartUser')->with('error', 'Stok produk ' . ($item['name'] ?? 'unknown') . ' tidak mencukupi atau produk tidak ditemukan. Keranjang dikosongkan.');
            }

            $currentPrice = $product->price;
            $quantity = $item['quantity'];

            $subtotal += $currentPrice * $quantity;

            $validatedCartDetails[$id] = [
                'quantity' => $quantity,
                'price' => $currentPrice,
                'total' => $currentPrice * $quantity,
            ];
        }

        // Hitungan Pajak dan Total
        $taxRate = 0.10;
        $tax = $subtotal * $taxRate;
        $totalAkhir = $subtotal + $tax;

        // 2. Transaksi Database
        try {
            DB::transaction(function () use ($validatedCartDetails, $userId, $paymentMethod, $subtotal, $tax, $totalAkhir) {

                // A. Simpan Header Order
                $order = Order::create([
                    'user_id'       => $userId,
                    'subtotal'      => $subtotal,
                    'tax'           => $tax,
                    // PERBAIKAN: Menggunakan 'total_price' sebagai kunci untuk menyimpan total akhir.
                    // Ini mengasumsikan admin dashboard membaca kolom ini.
                    'total_price'   => $totalAkhir,
                    'payment_method' => $paymentMethod,
                    'status'        => 'Pending',
                ]);

                // B. Simpan Detail Item Order dan Kurangi Stok
                foreach ($validatedCartDetails as $id => $detail) {
                    $product = Product::find($id);
                    $quantity = $detail['quantity'];

                    // Kurangi stok produk
                    $product->decrement('stock', $quantity);

                    // Simpan Detail Order
                    $order->details()->create([
                        'product_id' => $id,
                        'quantity'   => $quantity,
                        'price'      => $detail['price'],
                        'unit_price' => $detail['price'],
                        'total'      => $detail['total'],
                    ]);
                }

                // C. Kosongkan Keranjang
                session()->forget('cart');
            });

            // 3. Pengalihan Sukses
            return redirect()->route('orders.history')->with('success', 'Pesanan Anda telah berhasil diproses. Silakan tunggu konfirmasi Admin!');
        } catch (\Exception $e) {
            \Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->route('user.cartUser')->with([
                'error' => 'Gagal memproses pesanan. Silakan coba lagi.',
                'debug_error' => $e->getMessage(), //tambahan untuk menampilkan error ke view
            ]);
        }
    }

    /**
     * Tampilkan riwayat order user.
     */
    public function history()
    {
        $orders = Order::with('details.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }
}
