<nav x-data="{ open: false }" 
     class="bg-[#5c3d2e] text-white shadow-md sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- LEFT -->
            <div class="flex items-center space-x-8">

                <!-- Logo -->
                <a href="{{ url('/') }}" 
                   class="text-xl font-bold tracking-wide hover:text-[#e6c9a8] transition">
                    VivaLavida
                </a>

                <!-- Menu -->
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="{{url('/admin/dashboard')}}" class="hover:text-[#e6c9a8] transition">Dashboard</a>
                    <a href="{{url('/admin/product')}}" class="hover:text-[#e6c9a8] transition">Produk</a>
                    <a href="{{url('/admin/category')}}" class="hover:text-[#e6c9a8] transition">Kategori</a>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="hidden md:flex items-center space-x-4">

                @auth
                    <span class="text-sm">Hi, {{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-[#e6c9a8] text-[#5c3d2e] px-4 py-1.5 rounded-lg text-sm hover:bg-[#d9b894] transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-4 py-1.5 border border-[#e6c9a8] rounded-lg text-sm hover:bg-[#e6c9a8] hover:text-[#5c3d2e] transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}" 
                       class="bg-[#e6c9a8] text-[#5c3d2e] px-4 py-1.5 rounded-lg text-sm hover:bg-[#d9b894] transition">
                        Register
                    </a>
                @endauth
            </div>

            <!-- MOBILE BUTTON -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-white">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" class="md:hidden px-6 pb-4 space-y-2">
        <a href="#" class="block hover:text-[#e6c9a8]">Home</a>
        <a href="#" class="block hover:text-[#e6c9a8]">Produk</a>
        <a href="#" class="block hover:text-[#e6c9a8]">Tentang</a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left hover:text-[#e6c9a8]">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block hover:text-[#e6c9a8]">Login</a>
            <a href="{{ route('register') }}" class="block hover:text-[#e6c9a8]">Register</a>
        @endauth
    </div>
</nav>