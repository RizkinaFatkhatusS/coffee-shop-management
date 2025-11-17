<?php

namespace App\Http\Controllers;

use App\Models\Contact; // Pastikan Model Contact sudah ada
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Method untuk menampilkan form kontak (Dipanggil oleh Route GET /contact)
    public function index()
    {
        // View yang dipanggil: resources/views/user/contactUser.blade.php
        return view('user.contactUser');
    }

    // Method untuk menyimpan pesan kontak (Dipanggil oleh Route POST /contact)
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Simpan ke Database
        Contact::create($validated);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('user.contactUser')
                         ->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}