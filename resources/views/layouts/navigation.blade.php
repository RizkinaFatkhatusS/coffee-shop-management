<header class="bg-gradient-to-r from-[#d7b89a] to-[#4e3620] text-white shadow p-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6b4f4f&color=fff"
             alt="Avatar"
             class="w-10 h-10 rounded-full shadow border border-gray-700">
        
        <span class="font-semibold text-lg">{{ auth()->user()->name }}</span>
    </div>

    <nav class="flex items-center gap-8 text-sm font-medium">
        <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Home</a>
        <a href="{{ route('user.menuUser') }}" class="hover:text-yellow-400 transition">Menu</a>
        <a href="{{ route('user.aboutUser') }}" class="hover:text-yellow-400 transition">About</a>
        <a href="{{ route('user.contactUser') }}" class="hover:text-yellow-400 transition">Contact</a>
        <a href="{{ route('user.cartUser') }}" class="hover:text-yellow-400 transition flex items-center gap-1">
            <i class="fas fa-shopping-cart"></i> Cart
        </a>
    </nav>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2 rounded-lg shadow transition">
            Logout
        </button>
    </form>
</header>