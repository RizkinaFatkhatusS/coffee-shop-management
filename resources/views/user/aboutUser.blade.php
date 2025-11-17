<x-app-layout>
    {{-- Header Slot --}}
    <x-slot name="header"></x-slot>

    <div class="p-8 bg-[#f3e7db] min-h-screen"> 
        <div class="max-w-6xl mx-auto bg-[#fff8f0] rounded-2xl shadow-xl overflow-hidden">
            
            <div class="relative bg-[#4e3620] p-12 text-center text-white">
                <div class="absolute inset-0 bg-cover bg-center opacity-30" 
                     style="background-image: url('https://images.unsplash.com/photo-1517235086829-eb44a9557b77?fit=crop&w=1200&q=80');">
                </div>
                <div class="relative z-10">
                    <h1 class="text-5xl font-extrabold mb-3 tracking-wide">Tentang BeanLab Coffe</h1>
                    <p class="text-xl text-yellow-300 font-semibold italic">"Setiap biji menceritakan sebuah perjalanan."</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 p-10">
                
                {{-- Visi --}}
                <div class="border-l-4 border-[#c19a6b] pl-4">
                    <h2 class="text-3xl font-bold text-[#4e3620] mb-4 flex items-center gap-2">
                        <i class="fas fa-eye text-[#c19a6b]"></i> Visi Kami
                    </h2>
                    <p class="text-[#6b5b4d] leading-relaxed">
                        Menjadi kedai kopi terkemuka yang menyajikan pengalaman rasa otentik dan tak terlupakan, sambil mempromosikan praktik perdagangan yang adil dan berkelanjutan dari petani kopi global. Kami percaya bahwa kualitas dimulai dari sumber.
                    </p>
                </div>
                
                {{-- Misi --}}
                <div class="border-l-4 border-[#4e3620] pl-4">
                    <h2 class="text-3xl font-bold text-[#4e3620] mb-4 flex items-center gap-2">
                        <i class="fas fa-rocket text-[#4e3620]"></i>
                        Misi Kami
                    </h2>
                
                    <ul class="list-disc list-inside text-[#6b5b4d] space-y-2">
                        <li>
                            Memberikan produk kopi berkualitas premium dengan teknik
                            <span class="italic">roasting</span> yang sempurna.
                        </li>
                        <li>
                            Menciptakan suasana kafe yang hangat, nyaman, dan ramah untuk semua pelanggan.
                        </li>
                        <li>
                            Membangun hubungan jangka panjang dengan komunitas petani kopi.
                        </li>
                        <li>
                            Terus berinovasi dalam menu dan layanan untuk kepuasan pelanggan.
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="bg-[#f7ede3] p-10 mt-6">
                <h3 class="text-2xl font-bold text-[#4e3620] text-center mb-8">Filosofi Kopi Kami</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    
                    <div class="p-4">
                        <i class="fas fa-hand-holding-heart text-5xl text-red-400 mb-3"></i>
                        <h4 class="font-bold text-lg mb-1 text-[#4e3620]">Kualitas Terbaik</h4>
                        <p class="text-sm text-[#6b5b4d]">Hanya biji kopi Arabika dan Robusta terbaik yang dipilih langsung oleh *roaster* kami.</p>
                    </div>
                    
                    <div class="p-4">
                        <i class="fas fa-globe-americas text-5xl text-blue-400 mb-3"></i>
                        <h4 class="font-bold text-lg mb-1 text-[#4e3620]">Sumber Berkelanjutan</h4>
                        <p class="text-sm text-[#6b5b4d]">Berkomitmen pada *fair trade* untuk mendukung petani dan lingkungan mereka.</p>
                    </div>
                    
                    <div class="p-4">
                        <i class="fas fa-tools text-5xl text-green-400 mb-3"></i>
                        <h4 class="font-bold text-lg mb-1 text-[#4e3620]">Keahlian Barista</h4>
                        <p class="text-sm text-[#6b5b4d]">Setiap cangkir disiapkan dengan presisi dan gairah oleh Barista terlatih.</p>
                    </div>
                </div>
            </div>

            <div class="p-10 text-center bg-[#fff8f0] border-t border-[#e5d3c4]">
                <p class="text-xl font-semibold text-[#4e3620] mb-4">Siap Mencoba Kopi Kami?</p>
                <a href="{{ route('user.menuUser') }}" 
                   class="bg-[#c2854b] hover:bg-[#a86f3b] text-white font-bold px-8 py-3 rounded-full transition shadow-lg text-lg">
                    Lihat Menu Lengkap →
                </a>
            </div>

        </div>
    </div>
</x-app-layout>