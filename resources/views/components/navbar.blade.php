<header class="sticky top-0 z-40 bg-white border-b">
    <div class="flex items-center justify-between h-16 px-4 sm:px-6">
        {{-- Mobile Menu --}}
        <button class="lg:hidden text-xl">
            ☰
        </button>

        {{-- Search --}}
        <div class="hidden sm:block">
            <input type="text" placeholder="Search..." class="w-64 px-4 py-2 text-sm border rounded-lg outline-none focus:ring-2">
        </div>

        {{-- Right Side --}}
        <div class="flex items-center gap-4 ml-auto">
            {{-- Notification --}}
            <button class="text-xl">🔔</button>
        </div>

        {{-- Profile --}}
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center w-9 h-9 rounded-full bg-gray-900 text-black">S</div>
            <div class="hidden sm:block">
                <p class="text-sm font-medium">Sohel</p>
                <p class="text-xs text-gray-500">User</p>
            </div>
        </div>
    </div>
</header>