<nav x-data="{ open: false }" class="bg-[#f6f1eb]/80 backdrop-blur-md shadow-sm border-b border-[#e7dfd6] sticky top-0 z-50">
    
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center space-x-10">

                <!-- ✅ LOGO BARU -->
                <a href="{{ url('/redirect') }}" class="flex items-center gap-3">
                    
                    <!-- GANTI DENGAN FILE LOGO KAMU -->
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="Logo" 
                         class="h-10 w-10 object-cover rounded-full shadow">

                    <div class="flex flex-col leading-tight">
                        <span class="text-lg font-bold text-[#8B5E3C]">Viva Lavida</span>
                        <span class="text-xs text-gray-500">Admin Panel</span>
                    </div>
                </a>

                <!-- DASHBOARD -->
                <x-nav-link 
                    :href="url('/redirect')" 
                    :active="request()->is('redirect')"
                    class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition duration-200"
                    active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                >
                    Dashboard
                </x-nav-link>

                <!-- ADMIN MENU -->
                @if(Auth::user()->role === 'admin')
                    <x-nav-link 
                        :href="route('product.index')" 
                        :active="request()->routeIs('product.index')"
                        class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition"
                        active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                    >
                        Produk
                    </x-nav-link>

                    <x-nav-link 
                        :href="route('kategori.index')" 
                        :active="request()->routeIs('kategori.index')"
                        class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition"
                        active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                    >
                        Kategori
                    </x-nav-link>
                @endif

                <!-- MEMBER MENU -->
                @if(Auth::user()->role === 'member')
                    <x-nav-link 
                        :href="route('shop.index')" 
                        :active="request()->routeIs('shop.index')"
                        class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition"
                        active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                    >
                        Shop
                    </x-nav-link>

                    <x-nav-link 
                        :href="route('cart.index')" 
                        :active="request()->routeIs('cart.index')"
                        class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition"
                        active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                    >
                        Cart
                    </x-nav-link>

                    <x-nav-link 
                        :href="route('orders.index')" 
                        :active="request()->routeIs('orders.index')"
                        class="relative px-1 py-2 text-gray-700 hover:text-[#8B5E3C] transition"
                        active-class="text-[#8B5E3C] font-semibold after:absolute after:left-0 after:-bottom-1 after:w-full after:h-[2px] after:bg-[#8B5E3C]"
                    >
                        Pesanan Saya
                    </x-nav-link>
                @endif
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-[#ede5dc] transition">
                            
                            <div class="w-8 h-8 bg-[#d6c3b3] rounded-full flex items-center justify-center text-sm font-semibold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <span class="text-sm font-medium text-gray-700">
                                {{ Auth::user()->name }}
                            </span>

                            <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293L10 11.586l4.707-4.293" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- HAMBURGER -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 text-gray-600 hover:text-gray-800">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'hidden': ! open, 'inline-flex': open }"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

</nav>