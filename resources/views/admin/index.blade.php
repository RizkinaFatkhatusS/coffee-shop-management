@extends('layouts.admin')

@section('content')
        {{-- Memuat Font Awesome untuk ikon --}}
        <script src="https://www.google.com/search?q=https://kit.fontawesome.com/a076d05399.js"
            crossorigin="anonymous"></script>

        <div class="p-6 md:p-8 bg-gray-100 min-h-screen font-inter">
            {{-- Header Halaman --}}
            <h1 class="text-3xl font-extrabold text-gray-800 mb-8 border-b-2 border-orange-500 pb-2 flex items-center">
                <i class="fas fa-shopping-basket mr-3 text-orange-500"></i> Kelola Pesanan
            </h1>

            {{-- PERBAIKAN: Alert Dinamis untuk Flash Session PHP dan Feedback AJAX --}}
            @php
    // Tentukan pesan dan tipe alert dari session flash data (sukses atau error)
    $alert_message = session('success') ?? session('error');
    $alert_type = session('success') ? 'success' : (session('error') ? 'error' : null);
    // Tentukan kelas awal: hidden jika tidak ada pesan, atau kelas berdasarkan tipe pesan
    $alert_class = $alert_type == 'success' ? 'bg-green-100 border-green-300 text-green-800' : ($alert_type == 'error' ? 'bg-red-100 border-red-300 text-red-800' : 'hidden');
            @endphp

            {{-- Dynamic Alert Section: Selalu ada di DOM untuk digunakan oleh JS/AJAX --}}
            <div id="dynamic-alert"
                class="mb-6 p-4 border rounded-lg shadow-md transition duration-500 ease-in-out {{ $alert_class }} flex items-center">
                @if($alert_message)
                    <i class="fas fa-info-circle mr-3"></i> {{ $alert_message }}
                @endif
            </div>

            {{-- Main Table Card --}}
            <div class="overflow-x-auto bg-white shadow-2xl rounded-xl border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    {{-- PERBAIKAN: Header Gradasi Coklat Tua ke Muda --}}
                    <thead class="bg-gradient-to-r from-amber-700 to-orange-500">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">
                                Pelanggan & Kontak</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Produk
                                Detail</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Total
                                Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-white">Status
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-white w-1/5 min-w-[200px]">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($orders as $order)
                            {{-- Hapus: data-phone-number --}}
                            <tr class="hover:bg-orange-50/50 transition duration-150" data-order-id="{{ $order->id }}">
                                <td class="px-4 py-4 text-sm font-mono text-gray-800">#{{ $order->id }}</td>

                                {{-- Kolom Kontak (Nomor HP Dihapus) --}}
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    {{-- Nama Pengguna (User) --}}
                                    <p class="font-semibold text-gray-900">{{ $order->user->name ?? 'Guest' }}</p>

                                    {{-- Email Pengguna --}}
                                    <p class="text-xs text-gray-500 mt-1 flex items-center">
                                        <i class="fas fa-envelope mr-1 w-3"></i>
                                        {{ $order->user->email ?? 'Email tidak tersedia' }}
                                    </p>
                                    {{-- Hapus: Nomor HP --}}
                                </td>

                                {{-- Kolom Produk Detail --}}
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    @foreach ($order->details as $item)
                                        <p class="text-xs text-gray-600 truncate max-w-xs"
                                            title="{{ $item->product->name ?? 'Produk dihapus' }}">
                                            {{ $item->product->name ?? 'Produk dihapus' }} <span
                                                class="font-bold text-gray-900">(x{{ $item->quantity }})</span>
                                        </p>
                                    @endforeach
                                </td>

                                {{-- Kolom Total Harga --}}
                                <td class="px-4 py-4 text-sm font-extrabold text-green-600 whitespace-nowrap">
                                    Rp{{ number_format($order->total_price ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- Kolom Status (Visualisasi Modern) --}}
                                <td class="px-4 py-4">
                                    @php
        $status_map = [
            'Pending' => 'bg-yellow-500 text-white',
            'Processing' => 'bg-blue-500 text-white',
            'Completed' => 'bg-green-500 text-white',
            'Cancelled' => 'bg-red-500 text-white',
        ];
        $status_class = $status_map[$order->status] ?? 'bg-gray-400 text-white';
                                    @endphp
                                    <span id="status-badge-{{ $order->id }}"
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $status_class }} transition-colors duration-300">
                                        {{ $order->status }}
                                    </span>
                                </td>

                                {{-- PERBAIKAN: Kolom Aksi (Dirapikan) --}}
                                <td class="px-4 py-4 text-center">
                                    <div class="flex flex-col items-center space-y-2">
                                        {{-- Group Update Action: Flex Row for Select + Button --}}
                                        <form id="update-form-{{ $order->id }}" action="{{ route('admin.orders.updateStatus') }}"
                                            method="POST" class="flex items-center gap-1 update-form w-full max-w-[180px]">

                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            {{-- Tambahkan data phone_number di hidden field agar bisa diakses JS untuk WhatsApp
                                            --}}
                                            <input type="hidden" name="phone_number" value="{{ $order->phone_number ?? '' }}">

                                            {{-- Dropdown Status --}}
                                            <select name="status" id="status-select-{{ $order->id }}"
                                                class="border border-gray-300 rounded-lg px-2 py-1 text-xs focus:ring-blue-500 focus:border-blue-500 flex-grow text-gray-700">
                                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending
                                                </option>
                                                <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>
                                                    Processing</option>
                                                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>
                                                    Selesai
                                                </option>
                                                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Batal
                                                </option>
                                            </select>

                                            {{-- Tombol Update Status (Dibuat lebih ringkas) --}}
                                            <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-lg text-xs font-semibold transition duration-150 flex items-center justify-center flex-shrink-0 shadow-md hover:shadow-lg"
                                                title="Update Status">
                                                <i class="fas fa-arrow-right"></i>
                                            </button>
                                        </form>

                                        {{-- Tombol Hapus (Dibuat lebih menonjol sebagai tombol kecil) --}}
                                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pesanan #{{ $order->id }}?')"
                                            class="w-full max-w-[180px] text-center">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold text-red-600 hover:text-white bg-red-100 hover:bg-red-600 py-1 px-3 rounded-lg transition duration-150 w-full">
                                                <i class="fas fa-trash-alt mr-1"></i> Hapus Pesanan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500 bg-gray-50">
                                    <i class="fas fa-inbox text-4xl mb-3"></i><br>
                                    Belum ada pesanan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
            {{-- Tombol Back ke Dashboard Admin --}}
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center mb-6 bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-full text-sm transition duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard
            </a>
        </div>


        {{-- Custom Confirmation Modal for WhatsApp (Design diperbarui agar lebih bersih) --}}
        <div id="whatsapp-confirm-modal"
            class="fixed inset-0 bg-gray-900 bg-opacity-70 z-50 hidden flex items-center justify-center p-4">
            <div
                class="bg-white rounded-xl shadow-3xl max-w-sm w-full p-6 transform transition-all duration-300 scale-100 border border-gray-100">
                <h3 class="text-xl font-extrabold text-gray-800 mb-4 flex items-center border-b pb-2">
                    <i class="fab fa-whatsapp text-green-500 mr-2"></i> Konfirmasi Kirim Notifikasi
                </h3>
                <p class="text-gray-600 mb-4 text-sm">
                    Anda akan mengirim notifikasi status pesanan via WhatsApp dengan detail berikut:
                </p>
                <div class="p-3 bg-green-50 rounded-lg mb-4 text-sm border border-green-200">
                    <p class="mb-1"><strong>Pesanan ID:</strong> <span id="modal-order-id"
                            class="font-bold text-gray-700"></span></p>
                    <p class="mb-1"><strong>Status Baru:</strong> <span id="modal-new-status"
                            class="font-bold text-green-700"></span></p>
                    {{-- NOTE: Nomor HP tetap ditampilkan di modal jika ada datanya --}}
                    <p><strong>Tujuan (Nomor HP):</strong> <span id="modal-phone-number" class="font-bold text-gray-700"></span>
                    </p>
                </div>

                <p class="text-sm text-gray-500 mb-6">
                    Ini akan membuka jendela baru di WhatsApp Web/App Anda.
                </p>

                <div class="flex justify-end space-x-3">
                    <button id="cancel-whatsapp-btn" type="button"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition duration-150">
                        Batal
                    </button>
                    <button id="confirm-whatsapp-btn" type="button"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition duration-150 shadow-md shadow-green-400/50">
                        <i class="fab fa-whatsapp mr-1"></i> Kirim Sekarang
                    </button>
                </div>
            </div>
        </div>


@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Updated status map for the new visual style (color is text-white, background is colored)
            const statusMap = {
                'Pending': 'bg-yellow-500 text-white',
                'Processing': 'bg-blue-500 text-white',
                'Completed': 'bg-green-500 text-white',
                'Cancelled': 'bg-red-500 text-white'
            };

            const alertDiv = document.getElementById('dynamic-alert');

            // --- Custom Modal Elements ---
            const modal = document.getElementById('whatsapp-confirm-modal');
            const modalOrderId = document.getElementById('modal-order-id');
            const modalNewStatus = document.getElementById('modal-new-status');
            const modalPhoneNumber = document.getElementById('modal-phone-number');
            const confirmBtn = document.getElementById('confirm-whatsapp-btn');
            const cancelBtn = document.getElementById('cancel-whatsapp-btn');

            // Objek untuk menyimpan data pesanan yang akan dikonfirmasi (agar bisa diakses oleh tombol konfirmasi)
            let whatsappDataToConfirm = {};


            /**
             * Menampilkan pesan alert dinamis (sukses atau error).
             * @param {string} message - Pesan yang akan ditampilkan.
             * @param {string} type - 'success' atau 'error'.
             */
            function showAlert(message, type = 'success') {
                if (!alertDiv) return;

                // Reset kelas untuk menghilangkan kelas sebelumnya
                alertDiv.className = 'mb-6 p-4 border rounded-lg shadow-md transition duration-500 ease-in-out flex items-center';

                // Tentukan kelas styling berdasarkan tipe
                if (type === 'success') {
                    alertDiv.classList.add('bg-green-100', 'border-green-300', 'text-green-800');
                    alertDiv.innerHTML = `<i class="fas fa-check-circle mr-3"></i> ${message}`;
                } else if (type === 'error') {
                    alertDiv.classList.add('bg-red-100', 'border-red-300', 'text-red-800');
                    alertDiv.innerHTML = `<i class="fas fa-times-circle mr-3"></i> ${message}`;
                } else {
                    alertDiv.classList.add('bg-gray-100', 'border-gray-300', 'text-gray-800'); // Default
                    alertDiv.innerHTML = `<i class="fas fa-info-circle mr-3"></i> ${message}`;
                }

                // Tampilkan
                alertDiv.classList.remove('hidden');

                // Sembunyikan setelah 3 detik
                setTimeout(() => {
                    alertDiv.classList.add('hidden');
                    // Hapus kelas warna agar bersih saat muncul lagi
                    alertDiv.classList.remove('bg-green-100', 'border-green-300', 'text-green-800', 'bg-red-100', 'border-red-300', 'text-red-800', 'bg-gray-100', 'border-gray-300', 'text-gray-800');
                }, 3000);
            }

            /**
             * Membersihkan format nomor telepon (menghilangkan spasi, strip, dan memastikan format internasional tanpa '+').
             * @param {string} phone - Nomor telepon mentah.
             * @returns {string} Nomor telepon yang diformat.
             */
            function cleanPhoneNumber(phone) {
                if (!phone) return '';

                // Hapus semua karakter non-digit kecuali +
                let cleaned = phone.replace(/[^0-9+]/g, '');

                // Hapus '+' jika ada di awal
                if (cleaned.startsWith('+')) {
                    cleaned = cleaned.substring(1);
                }

                // Hapus '62' atau '0' jika ada di awal
                if (cleaned.startsWith('62')) {
                    // Biarkan jika sudah 62
                } else if (cleaned.startsWith('0')) {
                    // Ganti '0' di depan dengan '62'
                    cleaned = '62' + cleaned.substring(1);
                }

                // Minimal 9 digit (misal 628...)
                if (cleaned.length < 9) {
                    return '';
                }

                return cleaned;
            }

            /**
             * Membangun URL WhatsApp.
             * @param {string} phone - Nomor telepon pelanggan.
             * @param {string} orderId - ID Pesanan.
             * @param {string} status - Status Pesanan yang baru.
             * @returns {string} URL WhatsApp.
             */
            function buildWhatsAppUrl(phone, orderId, status) {
                const cleanPhone = cleanPhoneNumber(phone);

                if (cleanPhone === '') {
                    return '';
                }

                // Format pesan
                let message = `*UPDATE PESANAN COFFEE SHOP*\n`;
                message += `\n*No. Pesanan:* #${orderId}`;
                message += `\n*Status Terbaru:* ${status}`;

                // Tambahkan pesan kontekstual
                if (status === 'Processing') {
                    message += `\n\nPesanan Anda sedang kami siapkan. Mohon tunggu sebentar ya!`;
                } else if (status === 'Completed') {
                    message += `\n\nPesanan Anda telah *SELESAI* dan siap untuk dikirim/diambil. Terima kasih telah berbelanja!`;
                } else if (status === 'Cancelled') {
                    message += `\n\nPesanan Anda dibatalkan. Hubungi kami jika ada pertanyaan.`;
                } else {
                    message += `\n\nStatus pesanan Anda telah diperbarui.`;
                }

                // Encode pesan untuk URL
                const encodedMessage = encodeURIComponent(message);

                return `https://wa.me/${cleanPhone}?text=${encodedMessage}`;
            }

            /**
             * Menampilkan modal konfirmasi WhatsApp
             * @param {string} orderId - ID Pesanan.
             * @param {string} newStatus - Status Pesanan yang baru.
             * @param {string} phoneNumber - Nomor telepon pelanggan (mentah).
             */
            function showWhatsAppModal(orderId, newStatus, phoneNumber) {
                const cleanPhone = cleanPhoneNumber(phoneNumber);

                // Cek apakah nomor telepon valid sebelum menampilkan modal
                if (cleanPhone === '') {
                    showAlert('Gagal: Nomor HP pelanggan tidak tersedia atau tidak valid. Tidak dapat mengirim notifikasi WhatsApp.', 'error');
                    return;
                }

                // Simpan data ke variabel global sementara
                whatsappDataToConfirm = { orderId, newStatus, phoneNumber: cleanPhone };

                // Isi konten modal
                modalOrderId.textContent = `#${orderId}`;
                modalNewStatus.textContent = newStatus;
                modalPhoneNumber.textContent = `+${cleanPhone}`; // Tampilkan yang sudah bersih dengan +

                // Tampilkan modal
                modal.classList.remove('hidden');
            }

            // --- Event Listener untuk Tombol Konfirmasi di Modal ---
            confirmBtn.addEventListener('click', function () {
                modal.classList.add('hidden'); // Sembunyikan modal

                const { orderId, newStatus, phoneNumber } = whatsappDataToConfirm;

                if (phoneNumber) {
                    const whatsappUrl = buildWhatsAppUrl(phoneNumber, orderId, newStatus);
                    // Buka link di tab baru
                    window.open(whatsappUrl, '_blank');
                    showAlert('Notifikasi WhatsApp berhasil dibuka di tab baru.', 'success');
                } else {
                    showAlert('Gagal: Nomor HP tidak valid untuk WhatsApp.', 'error');
                }
            });

            // --- Event Listener untuk Tombol Batal di Modal ---
            cancelBtn.addEventListener('click', function () {
                modal.classList.add('hidden'); // Sembunyikan modal
            });


            // PERBAIKAN JS: Menyembunyikan alert session PHP setelah 3 detik jika ada
            if (alertDiv && !alertDiv.classList.contains('hidden')) {
                setTimeout(() => {
                    alertDiv.classList.add('hidden');
                }, 3000);
            }

            // --- Event Listener untuk Form Update Status (AJAX) ---
            document.querySelectorAll('.update-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const orderId = formData.get('order_id');
                    const newStatus = formData.get('status');
                    const url = this.getAttribute('action');

                    // Ambil nomor HP dari hidden input di dalam form
                    const phoneNumber = formData.get('phone_number') || '';

                    // Ambil token CSRF dari input tersembunyi
                    const token = form.querySelector('input[name="_token"]').value;

                    const requestBody = {
                        _method: 'PATCH',
                        order_id: orderId,
                        status: newStatus
                    };

                    fetch(url, {
                        method: 'POST', // Method harus POST untuk form submission yang mengandung _method=PATCH
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(requestBody) // Mengirimkan body JSON
                    })
                        .then(response => {
                            // Cek status respons HTTP
                            if (!response.ok) {
                                // Jika status bukan 2xx (misalnya 422, 500)
                                return response.json().then(errorData => {
                                    throw new Error(errorData.message || `Gagal dengan status ${response.status}`);
                                }).catch(() => {
                                    throw new Error(`Gagal mengupdate. Status HTTP: ${response.status}`);
                                });
                            }

                            const contentType = response.headers.get("content-type");
                            if (contentType && contentType.indexOf("application/json") !== -1) {
                                return response.json();
                            } else {
                                // Jika respons bukan JSON, lempar error
                                throw new Error('Respons server bukan JSON. Kemungkinan terjadi error di server.');
                            }
                        })
                        .then(data => {
                            if (data.success) {
                                // 1. Update Badge Status
                                const badge = document.getElementById(`status-badge-${orderId}`);
                                badge.textContent = newStatus;
                                // Hapus semua kelas styling lama sebelum menambahkan yang baru
                                badge.className = badge.className.split(' ').filter(c => !c.startsWith('bg-') && !c.startsWith('text-')).join(' ');
                                badge.classList.add('px-3', 'py-1', 'inline-flex', 'text-xs', 'leading-5', 'font-semibold', 'rounded-full', 'transition-colors', 'duration-300', ...statusMap[newStatus].split(' '));

                                // 2. Tampilkan pesan sukses
                                showAlert(data.message, 'success');

                                // 3. Tawarkan pengiriman notifikasi WhatsApp setelah sukses update (via modal)
                                showWhatsAppModal(orderId, newStatus, phoneNumber);
                            } else {
                                // Handle error jika respons JSON tapi success=false
                                console.error('Update failed:', data.message || 'Unknown error');
                                showAlert('Gagal mengupdate status: ' + (data.message || 'Unknown error'), 'error');
                            }
                        })
                        .catch(error => {
                            // Tangani kesalahan jaringan atau server
                            console.error('Error:', error);
                            showAlert('Terjadi kesalahan: ' + error.message, 'error');
                        });
                });
            });
        });
    </script>


@endsection