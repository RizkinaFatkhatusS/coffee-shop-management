<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;

// WAJIB DITAMBAHKAN: Import untuk Export Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport; 

class ReportController extends Controller
{
    public function index()
    {
        // Tentukan awal dan akhir bulan saat ini
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth(); 
        
        // Ambil pesanan yang sudah selesai (Completed)
        $completedOrders = Order::where('status', 'Completed')
            // Tambahkan filter tanggal untuk Bulan Ini
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            
            // Eager load user untuk mengambil nama pelanggan (Mencegah N+1 Query)
            ->with('user') 
            ->latest()
            ->paginate(10); // Menggunakan pagination
            
        // Arahkan ke view admin/sales_report.blade.php
        return view('admin.sales_report', compact('completedOrders')); 
    }

    /**
     * Metode baru untuk mengekspor data pesanan ke Excel.
     */
    public function exportOrders()
    {
        $fileName = 'Laporan_Penjualan_' . now()->format('Ymd_His') . '.xlsx';
        
        // Panggil Maatwebsite/Excel untuk mengunduh
        return Excel::download(new OrdersExport, $fileName);
    }
}