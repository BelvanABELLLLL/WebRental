<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#E8E8A0]">

    <!-- Navbar Custom User -->
    <nav class="bg-white border-b-2 border-black">
        <div class="flex justify-between items-center px-6">
            <!-- Menu Kiri -->
            <div class="flex items-center">
                <div class="py-4 text-2xl font-bold border-r-2 border-black pr-6 min-w-[150px]">
                    LinkLine
                </div>

                <a href="{{ route('dashboard') }}"
                    class="px-5 py-4 font-semibold hover:bg-gray-100 {{ Route::currentRouteName() === 'dashboard' ? 'border-b-4 border-blue-500' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('barang.list') }}"
                    class="px-5 py-4 font-semibold hover:bg-gray-100 {{ Route::currentRouteName() === 'barang.list' ? 'border-b-4 border-blue-500' : '' }}">
                    Produk
                </a>

                <a href="{{ route('cart.index') }}"
                    class="px-5 py-4 font-semibold hover:bg-gray-100 {{ Route::currentRouteName() === 'cart.index' ? 'border-b-4 border-blue-500' : '' }}">
                    Keranjang
                </a>

                <a href="{{ route('peminjaman.index') }}"
                    class="px-5 py-4 font-semibold hover:bg-gray-100 {{ Route::currentRouteName() === 'peminjaman.index' ? 'border-b-4 border-blue-500' : '' }}">
                    Peminjaman
                </a>
            </div>

            <!-- Menu Kanan: Dropdown User -->
            <div class="px-6">
                <details class="relative group">
                    <summary class="cursor-pointer list-none font-semibold py-4 flex items-center gap-2 hover:bg-gray-100 px-3">
                        {{ auth()->user()->name }} ▼
                    </summary>

                    <div class="absolute right-0 mt-2 bg-white border-2 border-black shadow-lg w-48 z-50 rounded-lg overflow-hidden">
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-3 hover:bg-gray-100 font-semibold">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="border-t-2 border-black">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-3 hover:bg-gray-100 font-semibold">
                                Logout
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="min-h-screen">
        @yield('content')
    </div>

</body>
</html>
