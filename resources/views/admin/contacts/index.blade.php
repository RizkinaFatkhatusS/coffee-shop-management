@extends('layouts.admin')

@section('content')

    {{-- Script untuk Modal Simulasi (Pengganti alert()) --}}
    <div id="message-modal"
        class="fixed inset-0 bg-stone-900 bg-opacity-70 flex items-center justify-center hidden z-50 transition-opacity duration-300">
        <div
            class="bg-white rounded-xl shadow-2xl p-6 w-11/12 max-w-lg transform scale-95 transition-transform duration-300">
            <h3 class="text-xl font-bold text-stone-800 mb-3 border-b pb-2 border-amber-300">
                <i class="fas fa-comment-dots mr-2 text-amber-600"></i> Pesan Lengkap
            </h3>
            <div id="modal-content"
                class="text-stone-600 whitespace-pre-wrap text-sm max-h-80 overflow-y-auto p-2 bg-stone-50 rounded-lg">
                <!-- Konten pesan akan dimasukkan di sini oleh JS -->
            </div>
            <div class="mt-4 flex justify-end">
                <button onclick="closeModal()"
                    class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <div class="p-6 bg-stone-50 min-h-screen">
        {{-- Header Halaman --}}
        <h1 class="text-3xl font-extrabold text-stone-800 mb-6 border-b-2 border-amber-600 pb-2">
            <i class="fas fa-inbox mr-2 text-amber-700"></i> Kelola Pesan Kontak
        </h1>

        {{-- Alert jika ada pesan sukses --}}
        @if (session('success'))
            {{-- Menggunakan warna teal yang netral untuk sukses --}}
            <div
                class="mb-4 p-4 bg-teal-100 border border-teal-300 text-teal-800 rounded-lg shadow-md transition duration-500 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto bg-white shadow-xl rounded-xl border border-stone-200">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-800"> {{-- Coklat Tua --}}
                    <tr>
                        <th
                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-100 w-1/12">
                            ID</th>
                        <th
                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-100 w-2/12">
                            Pengirim</th>
                        <th
                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-100 w-5/12">
                            Subjek & Pesan</th>
                        <th
                            class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-stone-100 w-2/12">
                            Tanggal Diterima</th>
                        <th
                            class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-stone-100 w-2/12">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    {{-- Menggunakan $contacts ?? [] untuk menghindari error Undefined Variable jika data kosong --}}
                    @forelse($contacts ?? [] as $contact)
                        <tr class="hover:bg-amber-50 transition duration-150"> {{-- Coklat Muda Hover --}}
                            <td class="px-4 py-3 text-sm font-mono text-stone-900">#{{ $contact->id }}</td>

                            {{-- Detail Pengirim --}}
                            <td class="px-4 py-3 text-sm text-stone-700">
                                <p class="font-medium text-stone-900">{{ $contact->name }}</p>
                                <p class="text-xs text-amber-700"> {{-- Warna Email Coklat Accent --}}
                                    <i class="fas fa-envelope mr-1"></i> {{ $contact->email }}
                                </p>
                            </td>

                            {{-- Subjek & Pesan (Dipotong) --}}
                            <td class="px-4 py-3 text-sm text-stone-700">
                                <p class="font-semibold text-stone-900 mb-1">
                                    <i class="fas fa-tag mr-1 text-amber-600"></i> {{ $contact->subject }}
                                </p>
                                <p class="text-xs text-stone-600 italic">
                                    {{ Str::limit($contact->message, 80) }}
                                    @if(strlen($contact->message) > 80)
                                        {{-- Memanggil fungsi JavaScript untuk menampilkan modal --}}
                                        <button onclick="openModal('{{ addslashes($contact->message) }}')"
                                            class="text-amber-600 hover:text-amber-800 font-semibold transition duration-150 hover:underline">
                                            [Baca Selengkapnya]
                                        </button>
                                    @endif
                                </p>
                            </td>

                            {{-- Tanggal Diterima --}}
                            <td class="px-4 py-3 text-center text-sm text-stone-500">
                                <i class="fas fa-clock mr-1 text-stone-400"></i> {{ $contact->created_at->format('d M Y') }}
                                <p class="text-xs text-stone-400">{{ $contact->created_at->format('H:i') }}</p>
                            </td>

                            {{-- Kolom Aksi --}}
                            <td class="px-4 py-3 text-center">
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pesan dari {{ $contact->name }} (ID: {{ $contact->id }})?')"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-500 hover:text-red-700 transition duration-150 p-2 rounded-full hover:bg-red-50"
                                        title="Hapus Pesan">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-stone-500 bg-stone-50">
                                <i class="fas fa-envelope-open-text text-4xl mb-3 text-stone-400"></i><br>
                                Kotak masuk kontak Anda masih kosong.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            @if(isset($contacts) && method_exists($contacts, 'links'))
                {{ $contacts->links() }}
            @endif
        </div>
        {{-- Tombol Kembali ke Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center mb-6 bg-stone-700 hover:bg-stone-800 text-white px-4 py-2 rounded-lg transition duration-200 shadow-lg font-semibold">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- JavaScript untuk Modal (Pengganti alert) --}}
    <script>
        function openModal(message) {
            document.getElementById('modal-content').innerText = message;
            document.getElementById('message-modal').classList.remove('hidden');
            document.getElementById('message-modal').classList.add('opacity-100');
        }

        function closeModal() {
            document.getElementById('message-modal').classList.add('hidden');
            document.getElementById('message-modal').classList.remove('opacity-100');
        }
    </script>
@endsection