<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        $admin = \App\Models\admins::create([
            'name' => 'Admin Forkaqy',
            'email' => 'admin@forkaqy.com',
            'password' => bcrypt('password123'),
        ]);

        // About
        \App\Models\About::create([
            'logo' => 'images/logo.png',
            'description' => 'FORKAQY adalah brand premium untuk perawatan kulit dan produk footwear berkualitas tinggi.',
            'vision' => 'Menjadi pemimpin produk leather care di Indonesia dengan kualitas internasional.',
            'mission' => json_encode(["Inovasi produk terus menerus", "Kualitas bahan terbaik", "Pelayanan pelanggan prima"]),
            'image' => 'images/about.jpg',
            'created_by' => $admin->id
        ]);

        // Carousels
        $carousels = [
            [
                'image' => 'images/banner1.jpg',
                'title' => 'Premium Leather Care',
                'description' => 'Expert formulations to preserve and enhance your finest leather goods',
                'button_text' => 'Discover Products',
                'button_url' => '#products',
                'order' => 1,
                'created_by' => $admin->id
            ],
            [
                'image' => 'images/banner2.jpg',
                'title' => 'Handcrafted Footwear',
                'description' => 'Timeless designs crafted with premium materials',
                'button_text' => 'View Collection',
                'button_url' => '#products',
                'order' => 2,
                'created_by' => $admin->id
            ]
        ];
        foreach ($carousels as $carousel) {
            \App\Models\Carousel::create($carousel);
        }

        // Contacts
        \App\Models\Contact::create([
            'email' => 'cs@forkaqy.com',
            'phone' => '+6281234567890',
            'customer_service_hours' => '08:00 - 17:00',
            'shopee_link' => 'https://shopee.co.id/forkaqy',
            'tokopedia_link' => 'https://tokopedia.com/forkaqy',
            'instagram_link' => 'https://instagram.com/forkaqy',
            'facebook_link' => 'https://facebook.com/forkaqy',
            'tiktok_link' => 'https://tiktok.com/@forkaqy',
            'created_by' => $admin->id
        ]);

        // Product Categories
        $categories = [
            ['name' => 'Sepatu (Boots)', 'description' => 'Produk sepatu jenis boots'],
            ['name' => 'Sepatu (Sneakers)', 'description' => 'Produk sepatu jenis sneakers'],
            ['name' => 'Leather Care FORKAQY', 'description' => 'Produk perawatan kulit'],
            ['name' => 'Aksesoris Sepatu', 'description' => 'Tali Sepatu, Insole, Heel Pad'],
        ];
        foreach ($categories as $category) {
            \App\Models\ProductCategory::create($category);
        }

        // Products
        $products = [
            [
                'name' => 'Premium Leather Boots',
                'description' => 'Sepatu boots kulit premium dengan bahan berkualitas tinggi',
                'price' => 1200000,
                'image' => 'images/products/boot1.jpg',
                'shopee_link' => 'https://shopee.co.id/boots1',
                'tokopedia_link' => 'https://tokopedia.com/boots1',
                'category_id' => 1,
                'created_by' => $admin->id
            ],
            [
                'name' => 'Wonder Balsam',
                'description' => 'Balsam perawatan kulit untuk semua jenis sepatu',
                'price' => 250000,
                'image' => 'images/products/balsam.jpg',
                'shopee_link' => 'https://shopee.co.id/balsam',
                'tokopedia_link' => 'https://tokopedia.com/balsam',
                'category_id' => 3,
                'created_by' => $admin->id
            ]
        ];
        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }

        // Navigations
        $navigations = [
            ['name' => 'Home', 'url' => '/', 'order' => 1, 'created_by' => $admin->id],
            ['name' => 'About', 'url' => '/about', 'order' => 2, 'created_by' => $admin->id],
            ['name' => 'Products', 'url' => '/products', 'order' => 3, 'created_by' => $admin->id],
            ['name' => 'FAQ', 'url' => '/faq', 'order' => 4, 'created_by' => $admin->id],
            ['name' => 'Contact', 'url' => '/contact', 'order' => 5, 'created_by' => $admin->id],
        ];
        foreach ($navigations as $nav) {
            \App\Models\Navigation::create($nav);
        }

        // FAQ
        \App\Models\Faq::create([
            'question' => 'Bagaimana cara merawat sepatu kulit?',
            'answer' => 'Gunakan balsam FORKAQY secara rutin setiap 2 minggu sekali untuk hasil terbaik',
            'email' => 'user@example.com',
            'is_answered' => true,
            'created_by' => $admin->id
        ]);

        // Top Links
        \App\Models\top_links::create([
            'name' => 'WhatsApp (DM for fast response)',
            'clicks' => 523,
            'ctr' => 4.20,
            'created_by' => $admin->id
        ]);

        // Top Products
        \App\Models\top_products::create([
            'product_id' => 1,
            'total_sales' => 155,
            'created_by' => $admin->id
        ]);

        // Website Analytics
        \App\Models\website_analytics::create([
            'total_views' => 12458,
            'ctr' => 4.20,
            'whatsapp_clicks' => 523,
            'created_by' => $admin->id
        ]);
    }
}
