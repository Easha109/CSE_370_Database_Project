<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $product_array = [
        
            [
                'product_name'=> 'Langra Mango',
                'category'=> 'Fruits',
                'price'=> 200,
                'stock'=> 50,
                'description'=> 'Fresh Langra mangoes from Rajshahi, Bangladesh. Known for its sweet taste and juicy texture.',
                'supplier'=> 'Rajshahi Fruits Ltd.'
              ],

              [
                'product_name'=> 'Parachute Coconut Oil',
                'category'=> 'Cosmetics',
                'price'=> 120,
                'stock'=> 150,
                'description'=> 'Pure coconut oil, ideal for hair nourishment and scalp treatment.',
                'supplier'=> 'Marico Bangladesh'
              ],

              [
                'product_name'=> 'Coca-Cola 500ml',
                'category'=> 'Soft Drinks',
                'price'=> 35,
                'stock'=> 300,
                'description'=> 'Refreshing Coca-Cola soft drink in 500ml bottle.',
                'supplier'=> 'Coca-Cola Bangladesh'
              ],
              [
                'product_name'=> 'Kurkure Masala Munch',
                'category'=> 'Snacks',
                'price'=> 10,
                'stock'=> 500,
                'description'=> 'Crunchy and spicy chips with a masala flavor.',
                'supplier'=> 'PepsiCo Bangladesh'
              ],
              [
                'product_name'=> 'Cadbury Dairy Milk',
                'category'=> 'Chocolates',
                'price'=> 65,
                'stock'=> 200,
                'description'=> 'Smooth and creamy Cadbury Dairy Milk chocolate bar.',
                'supplier'=> 'Mondelez Bangladesh'
              ],
              [
                'product_name'=> 'Nestlé Milo',
                'category'=> 'Beverages',
                'price'=> 270,
                'stock'=> 150,
                'description'=> 'Malted milk powder that provides essential vitamins and minerals.',
                'supplier'=> 'Nestlé Bangladesh'
              ],
              [
                'product_name'=> 'Pran Orange Juice 1L',
                'category'=> 'Juice',
                'price'=> 90,
                'stock'=> 180,
                'description'=> 'Refreshing orange juice made from Bangladeshi-grown oranges.',
                'supplier'=> 'PRAN Group'
              ],
              [
                'product_name'=> 'Alu Bukhara',
                'category'=> 'Dried Fruits',
                'price'=> 200,
                'stock'=> 75,
                'description'=> 'Premium quality Alu Bukhara, perfect for making chutneys and desserts.',
                'supplier'=> 'Bengal Dry Fruits Ltd.'
              ],
              [
                'product_name'=> 'Pepsi 1.25L',
                'category'=> 'Soft Drinks',
                'price'=> 50,
                'stock'=> 250,
                'description'=> 'Classic Pepsi soft drink in a 1.25L bottle.',
                'supplier'=> 'PepsiCo Bangladesh'
              ],
              [
                'product_name'=> 'Bombay Sweets Mr. Twist',
                'category'=> 'Snacks',
                'price'=> 15,
                'stock'=> 400,
                'description'=> 'Crunchy and tangy potato-based snack.',
                'supplier'=> 'Bombay Sweets & Co.'
              ],
              [
                'product_name'=> 'Meena Herbal Face Wash',
                'category'=> 'Cosmetics',
                'price'=> 140,
                'stock'=> 90,
                'description'=> 'Herbal face wash enriched with natural ingredients.',
                'supplier'=> 'Meena Herbal Ltd.'
              ],
              [
                'product_name'=> 'Fanta 500ml',
                'category'=> 'Soft Drinks',
                'price'=> 30,
                'stock'=> 280,
                'description'=> 'Refreshing Fanta soft drink in a 500ml bottle.',
                'supplier'=> 'Coca-Cola Bangladesh'
              ],
              [
                'product_name'=> 'Pran Mango Juice 1L',
                'category'=> 'Juice',
                'price'=> 85,
                'stock'=> 160,
                'description'=> 'Delicious mango juice made from locally-sourced mangoes.',
                'supplier'=> 'PRAN Group'
              ],
              [
                'product_name'=> 'Lifebuoy Hand Wash',
                'category'=> 'Personal Care',
                'price'=> 75,
                'stock'=> 130,
                'description'=> 'Anti-bacterial hand wash to keep hands clean and protected.',
                'supplier'=> 'Unilever Bangladesh'
              ],
              [
                'product_name'=> 'Sunsilk Shampoo Black Shine',
                'category'=> 'Hair Care',
                'price'=> 220,
                'stock'=> 110,
                'description'=> 'Sunsilk shampoo enriched with natural oils for shiny, black hair.',
                'supplier'=> 'Unilever Bangladesh'
              ],
              [
                'product_name'=> 'Deshi Tomato',
                'category'=> 'Vegetables',
                'price'=> 60,
                'stock'=> 200,
                'description'=> 'Fresh locally-grown tomatoes, perfect for salads and cooking.',
                'supplier'=> 'Dhaka Vegetable Traders'
              ],
              [
                'product_name'=> 'Alpona Aloo Chips',
                'category'=> 'Snacks',
                'price'=> 20,
                'stock'=> 350,
                'description'=> 'Crispy and delicious potato chips with a hint of spice.',
                'supplier'=> 'Alpona Foods Ltd.'
              ]
    ];

    //Inserting them all into dbms, $emp is just a placeholder
    foreach ($product_array as $prod) {
        Product::create($prod);
    }

    }
}