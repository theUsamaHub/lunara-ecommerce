<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@lunara.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Customer
        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            'Men\'s Fashion' => ['T-Shirts', 'Shirts', 'Pants', 'Jackets', 'Sneakers'],
            'Women\'s Fashion' => ['Dresses', 'Tops', 'Skirts', 'Bags', 'Heels'],
            'Electronics' => ['Headphones', 'Speakers', 'Watches', 'Cameras'],
            'Home & Living' => ['Furniture', 'Lighting', 'Decor', 'Textiles'],
            'Accessories' => ['Sunglasses', 'Belts', 'Wallets', 'Jewelry'],
        ];

        foreach ($categories as $name => $children) {
            $parent = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => true,
            ]);

            foreach ($children as $child) {
                Category::create([
                    'name' => $child,
                    'slug' => Str::slug($child),
                    'parent_id' => $parent->id,
                    'is_active' => true,
                ]);
            }
        }

        // Create Brands
        $brands = [
            ['name' => 'Luxe Essentials', 'country' => 'France'],
            ['name' => 'Urban Thread', 'country' => 'United States'],
            ['name' => 'Nordic Craft', 'country' => 'Sweden'],
            ['name' => 'Milano Style', 'country' => 'Italy'],
            ['name' => 'Tokyo Vibes', 'country' => 'Japan'],
            ['name' => 'Berlin Minimal', 'country' => 'Germany'],
        ];

        $brandModels = collect();
        foreach ($brands as $brand) {
            $brandModels->push(Brand::create([
                'name' => $brand['name'],
                'slug' => Str::slug($brand['name']),
                'country' => $brand['country'],
                'is_active' => true,
            ]));
        }

        // Create Products
        $products = [
            ['name' => 'Premium Cotton T-Shirt', 'price' => 49.99, 'category' => 'T-Shirts', 'brand' => 'Luxe Essentials'],
            ['name' => 'Slim Fit Oxford Shirt', 'price' => 89.99, 'category' => 'Shirts', 'brand' => 'Urban Thread'],
            ['name' => 'Tailored Chinos', 'price' => 129.99, 'category' => 'Pants', 'brand' => 'Milano Style'],
            ['name' => 'Leather Biker Jacket', 'price' => 349.99, 'category' => 'Jackets', 'brand' => 'Berlin Minimal'],
            ['name' => 'Classic White Sneakers', 'price' => 179.99, 'category' => 'Sneakers', 'brand' => 'Nordic Craft'],
            ['name' => 'Floral Summer Dress', 'price' => 159.99, 'category' => 'Dresses', 'brand' => 'Luxe Essentials'],
            ['name' => 'Silk Blouse', 'price' => 119.99, 'category' => 'Tops', 'brand' => 'Milano Style'],
            ['name' => 'Pleated Midi Skirt', 'price' => 99.99, 'category' => 'Skirts', 'brand' => 'Tokyo Vibes'],
            ['name' => 'Leather Crossbody Bag', 'price' => 249.99, 'category' => 'Bags', 'brand' => 'Milano Style'],
            ['name' => 'Suede Block Heels', 'price' => 189.99, 'category' => 'Heels', 'brand' => 'Luxe Essentials'],
            ['name' => 'Wireless Noise-Canceling Headphones', 'price' => 299.99, 'category' => 'Headphones', 'brand' => 'Nordic Craft'],
            ['name' => 'Portable Bluetooth Speaker', 'price' => 149.99, 'category' => 'Speakers', 'brand' => 'Tokyo Vibes'],
            ['name' => 'Smart Watch Pro', 'price' => 399.99, 'category' => 'Watches', 'brand' => 'Berlin Minimal'],
            ['name' => 'Minimalist Wall Clock', 'price' => 79.99, 'category' => 'Decor', 'brand' => 'Berlin Minimal'],
            ['name' => 'Designer Sunglasses', 'price' => 219.99, 'category' => 'Sunglasses', 'brand' => 'Milano Style'],
            ['name' => 'Italian Leather Belt', 'price' => 69.99, 'category' => 'Belts', 'brand' => 'Milano Style'],
            ['name' => 'Minimalist Wallet', 'price' => 59.99, 'category' => 'Wallets', 'brand' => 'Berlin Minimal'],
            ['name' => 'Gold Chain Necklace', 'price' => 149.99, 'category' => 'Jewelry', 'brand' => 'Luxe Essentials'],
            ['name' => 'Linen Throw Pillow', 'price' => 45.99, 'category' => 'Textiles', 'brand' => 'Nordic Craft'],
            ['name' => 'Industrial Table Lamp', 'price' => 189.99, 'category' => 'Lighting', 'brand' => 'Berlin Minimal'],
        ];

        $productModels = collect();
        foreach ($products as $index => $data) {
            $category = Category::where('name', $data['category'])->first();
            $brand = Brand::where('name', $data['brand'])->first();

            $product = Product::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'sku' => 'SKU-' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'brand_id' => $brand?->id,
                'description' => 'Crafted with premium materials and attention to detail, this piece embodies timeless elegance. Perfect for the modern individual who appreciates quality and style.',
                'short_description' => 'Premium quality, timeless design.',
                'price' => $data['price'],
                'discount_price' => $index % 3 === 0 ? round($data['price'] * 0.8, 2) : null,
                'stock' => rand(10, 100),
                'status' => 'active',
                'is_featured' => $index < 4,
                'is_trending' => $index >= 4 && $index < 8,
                'is_new_arrival' => $index >= 8 && $index < 12,
                'is_best_seller' => $index >= 12,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);

            if ($category) {
                $product->categories()->attach($category->id);
            }

            $productModels->push($product);
        }

        // Create Reviews
        $reviewTexts = [
            ['title' => 'Amazing quality!', 'body' => 'Absolutely love this product. The quality exceeded my expectations and the fit is perfect. Will definitely be buying more from this brand.'],
            ['title' => 'Great value', 'body' => 'For the price, this is exceptional. The materials feel premium and the craftsmanship is top-notch. Highly recommend!'],
            ['title' => 'Perfect fit', 'body' => 'This fits exactly as expected. True to size and very comfortable. The attention to detail is impressive.'],
            ['title' => 'Stunning design', 'body' => 'The design is even more beautiful in person. I receive compliments every time I wear it. Worth every penny.'],
            ['title' => 'Excellent purchase', 'body' => 'Very happy with this purchase. Fast shipping, beautiful packaging, and the product itself is flawless.'],
            ['title' => 'Love it!', 'body' => 'This has become my go-to piece. Versatile, stylish, and incredibly well-made. A must-have in any wardrobe.'],
        ];

        foreach ($productModels->take(12) as $product) {
            $review = $reviewTexts[array_rand($reviewTexts)];
            Review::create([
                'user_id' => $customer->id,
                'product_id' => $product->id,
                'rating' => rand(4, 5),
                'title' => $review['title'],
                'body' => $review['body'],
                'is_verified_purchase' => true,
            ]);
        }
    }
}
