<aside class="fixed top-0 left-0 w-64 h-screen bg-[#faf7f2] shadow-xl">
    
    {{-- Logo / Header --}}
    <div class="p-6 text-center border-b border-[#e8dfd1]">
        <h1 class="text-2xl font-semibold text-gray-800 tracking-wide">
            My App
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Dashboard
        </p>
    </div>

    {{-- Menu --}}
    <nav class="mt-6 space-y-1">

        <a href="{{ route('tampilproduct') }}"
           class="flex items-center px-6 py-3 text-gray-700
                  hover:bg-[#f1e9dd] hover:text-gray-900
                  transition rounded-r-full">
            <span class="text-sm font-medium tracking-wide">
                Product
            </span>
        </a>

        <a href="{{ route('kategori.index') }}"
           class="flex items-center px-6 py-3 text-gray-700
                  hover:bg-[#f1e9dd] hover:text-gray-900
                  transition rounded-r-full">
            <span class="text-sm font-medium tracking-wide">
                Category
            </span>
        </a>

    </nav>
</aside>
