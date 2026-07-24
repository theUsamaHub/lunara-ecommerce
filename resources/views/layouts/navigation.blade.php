<nav x-data="{ mobileMenuOpen: false, cartCount: {{ auth()->check() ? auth()->user()->cart?->items->sum('quantity') ?? 0 : 0 }} }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-black">
                    LUNARA
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Home</a>
                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Shop</a>
                <a href="{{ route('brands.index') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Brands</a>
                <a href="{{ route('search') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Search</a>
            </div>

            <!-- Right Side -->
            <div class="hidden md:flex items-center space-x-6">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Admin</a>
                    @endif
                @endauth

                <!-- Wishlist -->
                @auth
                    <a href="{{ route('wishlist.index') }}" class="text-gray-600 hover:text-black transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </a>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-black transition-colors relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-show="cartCount > 0" x-text="cartCount" class="absolute -top-2 -right-2 bg-black text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"></span>
                </a>

                <!-- Auth -->
                @guest
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-black transition-colors text-sm font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-black text-white px-5 py-2 rounded-full text-sm font-medium hover:bg-gray-800 transition-colors">Register</a>
                @else
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm text-gray-600 hover:text-black transition-colors">
                                {{ auth()->user()->name }}
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <x-dropdown-link :href="route('orders.index')">Orders</x-dropdown-link>
                            <x-dropdown-link :href="route('wishlist.index')">Wishlist</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Logout</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endguest
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-gray-100">
        <div class="py-4 px-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-gray-600 hover:text-black">Home</a>
            <a href="{{ route('products.index') }}" class="block text-gray-600 hover:text-black">Shop</a>
            <a href="{{ route('brands.index') }}" class="block text-gray-600 hover:text-black">Brands</a>
            <a href="{{ route('cart.index') }}" class="block text-gray-600 hover:text-black">Cart</a>
            @auth
                <a href="{{ route('profile.edit') }}" class="block text-gray-600 hover:text-black">Profile</a>
                <a href="{{ route('orders.index') }}" class="block text-gray-600 hover:text-black">Orders</a>
            @else
                <a href="{{ route('login') }}" class="block text-gray-600 hover:text-black">Login</a>
                <a href="{{ route('register') }}" class="block text-gray-600 hover:text-black">Register</a>
            @endauth
        </div>
    </div>
</nav>
