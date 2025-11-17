<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="p-8 bg-[#f3e7db] min-h-screen"> 
        <div class="max-w-7xl mx-auto">
            
            <div class="text-center mb-10 p-6 bg-[#fff8f0] rounded-xl shadow-lg border-t-4 border-[#B99779]">
                <h1 class="text-4xl font-extrabold text-[#4e3620] mb-2">Hubungi Kami</h1>
                <p class="text-lg text-[#6b5b4d]">Kami senang mendengar dari Anda. Kirimkan pertanyaan, saran, atau masukan Anda.</p>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">Ada masalah dengan data yang Anda kirim.</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 bg-[#fff8f0] p-8 rounded-xl shadow-lg">
                    <h2 class="text-2xl font-bold text-[#4e3620] mb-6 border-b pb-2 border-[#D7B89A]">Kirim Pesan Kepada Kami</h2>
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf 

                        <div>
                            <label for="name" class="block text-sm font-medium text-[#4e3620]">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="mt-1 block w-full border-[#D7B89A] rounded-lg shadow-sm focus:border-[#B99779] focus:ring-[#B99779] @error('name') border-red-500 @enderror">
                            @error('name') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-[#4e3620]">Alamat Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   class="mt-1 block w-full border-[#D7B89A] rounded-lg shadow-sm focus:border-[#B99779] focus:ring-[#B99779] @error('email') border-red-500 @enderror">
                            @error('email') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-[#4e3620]">Subjek</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                                   class="mt-1 block w-full border-[#D7B89A] rounded-lg shadow-sm focus:border-[#B99779] focus:ring-[#B99779] @error('subject') border-red-500 @enderror">
                            @error('subject') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-[#4e3620]">Pesan Anda</label>
                            <textarea id="message" name="message" rows="4" required
                                      class="mt-1 block w-full border-[#D7B89A] rounded-lg shadow-sm focus:border-[#B99779] focus:ring-[#B99779] @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-4">
                            <button type="submit"
                                    class="w-full bg-[#4e3620] hover:bg-[#3b2a19] text-white font-bold py-3 px-4 rounded-lg shadow-md transition">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-[#fff8f0] p-6 rounded-xl shadow-lg border-l-4 border-[#4e3620]">
                        <h3 class="text-xl font-bold text-[#4e3620] mb-4">Informasi Kontak</h3>
                        <div class="space-y-3 text-[#6b5b4d]">
                            <p class="flex items-center gap-3">
                                <i class="fas fa-map-marker-alt text-lg text-[#B99779]"></i> 
                                Jl. Kopi Senja No. 10, Jakarta
                            </p>
                            <p class="flex items-center gap-3">
                                <i class="fas fa-phone-alt text-lg text-[#B99779]"></i> 
                                (021) 123-4567
                            </p>
                            <p class="flex items-center gap-3">
                                <i class="fas fa-envelope text-lg text-[#B99779]"></i> 
                                support@BeanLabCoffe.com
                            </p>
                        </div>
                        
                        <h4 class="text-md font-bold text-[#4e3620] mt-5 mb-2">Jam Operasional</h4>
                        <p class="text-sm text-[#6b5b4d]">Senin - Jumat: 08:00 - 22:00 WIB</p>
                        <p class="text-sm text-[#6b5b4d]">Sabtu - Minggu: 09:00 - 23:00 WIB</p>
                    </div>

                    <div class="bg-[#fff8f0] p-6 rounded-xl shadow-lg">
                        <h3 class="text-xl font-bold text-[#4e3620] mb-3">Temukan Kami</h3>
                    
                        <div class="h-48 rounded-lg overflow-hidden border border-[#D7B89A]">
                            <iframe
                                src="https://www.google.com/maps/embed?pb..."
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>