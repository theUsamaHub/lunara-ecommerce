<footer class="bg-black text-white">
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="col-span-1">
                <h3 class="text-2xl font-bold mb-4">LUNARA</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Premium lifestyle store curated for the modern individual. Quality, elegance, and sophistication in every piece.</p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider mb-4">Shop</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors">All Products</a></li>
                    <li><a href="{{ route('brands.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors">Brands</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">New Arrivals</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Sale</a></li>
                </ul>
            </div>

            <!-- Help -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider mb-4">Help</h4>
                <ul class="space-y-3">
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Contact Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">FAQs</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Shipping & Returns</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Size Guide</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider mb-4">Stay Updated</h4>
                <p class="text-gray-400 text-sm mb-4">Subscribe for exclusive offers and updates.</p>
                <form class="flex">
                    <input type="email" placeholder="Your email" class="bg-gray-900 text-white px-4 py-2 rounded-l-full text-sm flex-1 focus:outline-none focus:ring-1 focus:ring-gray-600">
                    <button type="submit" class="bg-white text-black px-6 py-2 rounded-r-full text-sm font-medium hover:bg-gray-200 transition-colors">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} Lunara. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Privacy Policy</a>
                <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
