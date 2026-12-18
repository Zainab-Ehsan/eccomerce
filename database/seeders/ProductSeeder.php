<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Electronics',
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with comfortable ear cushions.',
                'price' => 5999.00,
                'quantity' => 25,
            ],
            [
                'category' => 'Electronics',
                'name' => 'Smart Watch',
                'description' => 'Modern smartwatch with fitness tracking and notifications.',
                'price' => 8499.00,
                'compare_at' => 9999.00,
                'quantity' => 15,
            ],
            [
                'category' => 'Electronics',
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard designed for gaming and productivity.',
                'price' => 7499.00,
                'quantity' => 10,
            ],

            [
                'category' => 'Fashion',
                'name' => 'Classic T-Shirt',
                'description' => 'Comfortable premium cotton t-shirt for everyday wear.',
                'price' => 1999.00,
                'quantity' => 40,
            ],
            [
                'category' => 'Fashion',
                'name' => 'Denim Jacket',
                'description' => 'Classic denim jacket suitable for casual outfits.',
                'price' => 4999.00,
                'compare_at' => 6499.00,
                'quantity' => 20,
            ],
            [
                'category' => 'Fashion',
                'name' => 'Sports Shoes',
                'description' => 'Lightweight sports shoes designed for daily activities.',
                'price' => 6999.00,
                'quantity' => 18,
            ],

            [
                'category' => 'Home & Living',
                'name' => 'Table Lamp',
                'description' => 'Minimalist table lamp for bedrooms, offices and study areas.',
                'price' => 2499.00,
                'quantity' => 30,
            ],
            [
                'category' => 'Home & Living',
                'name' => 'Office Chair',
                'description' => 'Ergonomic office chair designed for comfortable working.',
                'price' => 14999.00,
                'quantity' => 8,
            ],
            [
                'category' => 'Home & Living',
                'name' => 'Coffee Mug',
                'description' => 'Simple ceramic coffee mug for everyday use.',
                'price' => 999.00,
                'quantity' => 50,
            ],
        ];

        foreach ($products as $index => $productData) {
            $category = Category::where('slug', Str::slug($productData['category']))->firstOrFail();

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($productData['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'sku' => 'SS-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'price' => $productData['price'],
                    'compare_at_price' => $productData['compare_at'] ?? null,
                    'is_featured' => $index < 6,
                    'image' => null,
                    'is_active' => true,
                ]
            );

            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'quantity' => $productData['quantity'],
                    'low_stock_threshold' => 5,
                ]
            );
        }
    }
}
