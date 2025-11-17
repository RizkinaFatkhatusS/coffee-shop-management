<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Tampilkan semua pesanan (admin).
     */
    public function index()
    {
        // PERBAIKAN: Ganti 'product' menjadi 'orderDetails.product'
        // Ini memuat relasi user, detail pesanan (orderDetails), dan produk di dalamnya.
        $orders = Order::with(['user', 'details.product'])
            ->latest()
            ->paginate(10);

        return view('admin.index', compact('orders'));
    }

    /**
     * Update status pesanan.
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|string|in:Pending,Processing,Completed,Cancelled',
        ]);

        // Update semua order sekaligus
        $order = Order::findOrFail($request->order_id);
        $order->status = $request->status;
        $order->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui!',
                'status' => $order->status
            ]);
        }
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Hapus pesanan.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus.');
    }
}