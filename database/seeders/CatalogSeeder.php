<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Digital Camera', 'slug' => 'digital-camera'],
            ['name' => 'Audio', 'slug' => 'audio'],
            ['name' => 'Mobile', 'slug' => 'mobile'],
            ['name' => 'Computer', 'slug' => 'computer'],
        ];

        $categoryMap = [];
        foreach ($categories as $category) {
            $model = Category::firstOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
            $categoryMap[$category['slug']] = $model->id;
        }

        $products = [
            [
                'name' => 'Lumina Pro DSLR',
                'slug' => 'lumina-pro-dslr',
                'category' => 'digital-camera',
                'price' => 779.00,
                'stock' => 12,
                'image' => '/frontend/images/product/product-dc-01.jpg',
            ],
            [
                'name' => 'Aperture X100',
                'slug' => 'aperture-x100',
                'category' => 'digital-camera',
                'price' => 899.00,
                'stock' => 8,
                'image' => '/frontend/images/product/product-dc-02.jpg',
            ],
            [
                'name' => 'Focus Lite Mirrorless',
                'slug' => 'focus-lite-mirrorless',
                'category' => 'digital-camera',
                'price' => 659.00,
                'stock' => 15,
                'image' => '/frontend/images/product/product-dc-03.jpg',
            ],
            [
                'name' => 'Studio Monitor S9',
                'slug' => 'studio-monitor-s9',
                'category' => 'audio',
                'price' => 249.00,
                'stock' => 20,
                'image' => '/frontend/images/product/product-ad-09.jpg',
            ],
            [
                'name' => 'Pulse Bass Speaker',
                'slug' => 'pulse-bass-speaker',
                'category' => 'audio',
                'price' => 199.00,
                'stock' => 18,
                'image' => '/frontend/images/product/product-ad-10.jpg',
            ],
            [
                'name' => 'Aurora Hi-Fi Set',
                'slug' => 'aurora-hi-fi-set',
                'category' => 'audio',
                'price' => 349.00,
                'stock' => 10,
                'image' => '/frontend/images/product/product-ad-12.jpg',
            ],
            [
                'name' => 'Nova X Smartphone',
                'slug' => 'nova-x-smartphone',
                'category' => 'mobile',
                'price' => 499.00,
                'stock' => 25,
                'image' => '/frontend/images/product/product-mb-13.jpg',
            ],
            [
                'name' => 'Nova X Plus',
                'slug' => 'nova-x-plus',
                'category' => 'mobile',
                'price' => 599.00,
                'stock' => 14,
                'image' => '/frontend/images/product/product-mb-14.jpg',
            ],
            [
                'name' => 'Nova Mini 5G',
                'slug' => 'nova-mini-5g',
                'category' => 'mobile',
                'price' => 429.00,
                'stock' => 30,
                'image' => '/frontend/images/product/product-mb-16.jpg',
            ],
            [
                'name' => 'Atlas Desktop Pro',
                'slug' => 'atlas-desktop-pro',
                'category' => 'computer',
                'price' => 1099.00,
                'stock' => 6,
                'image' => '/frontend/images/product/product-cp-05.jpg',
            ],
            [
                'name' => 'Atlas Workstation',
                'slug' => 'atlas-workstation',
                'category' => 'computer',
                'price' => 1299.00,
                'stock' => 4,
                'image' => '/frontend/images/product/product-cp-07.jpg',
            ],
            [
                'name' => 'Atlas Compact PC',
                'slug' => 'atlas-compact-pc',
                'category' => 'computer',
                'price' => 899.00,
                'stock' => 11,
                'image' => '/frontend/images/product/product-cp-08.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $categoryMap[$product['category']] ?? null,
                    'name' => $product['name'],
                    'description' => $product['name'] . ' available now.',
                    'image' => $product['image'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
