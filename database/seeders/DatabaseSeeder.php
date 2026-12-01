<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Faker\Generator;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const PRODUCT_TARGET = 2000;

    private const CATEGORY_DATA = [
        'Electronics' => [
            'price' => [20, 1500],
            'brands' => ['Sony', 'Samsung', 'Apple', 'LG', 'JBL', 'Anker', 'Xiaomi', 'Lenovo', 'HP', 'Asus', 'Bose', 'Logitech'],
            'items' => ['Wireless Headphones', 'Bluetooth Speaker', 'Smart TV', 'Laptop', 'Smartphone', 'Tablet', 'Power Bank', 'Mechanical Keyboard', 'Gaming Mouse', 'Webcam', 'Monitor', 'Wireless Earbuds', 'Smartwatch', 'External SSD', 'USB-C Hub', 'Wi-Fi Router'],
            'variants' => ['Pro', 'Max', 'Ultra', 'Lite', 'Mini', 'Plus', 'X', 'S', 'Air', 'Elite'],
        ],
        'Books' => [
            'price' => [8, 45],
        ],
        'Shoes' => [
            'price' => [35, 250],
            'brands' => ['Nike', 'Adidas', 'Puma', 'New Balance', 'Vans', 'Converse', 'Skechers', 'Under Armour', 'Reebok', 'Fila', 'Asics', 'Merrell'],
            'items' => ['Air Max', 'Ultraboost', 'Running Shoes', 'Classic Sneakers', 'Slip-Ons', 'High Tops', 'Trail Runners', 'Basketball Shoes', 'Training Shoes', 'Canvas Shoes', 'Hiking Boots', 'Court Sneakers'],
            'variants' => ['2024', '2025', '2.0', '3.0', 'SE', 'GT', 'Flyknit', 'Boost', 'Sport', 'Retro'],
        ],
        'Clothing' => [
            'price' => [10, 150],
            'brands' => ["Levi's", 'Uniqlo', 'H&M', 'Zara', 'Nike', 'Adidas', 'Gap', 'Under Armour', 'Lacoste', 'Champion'],
            'items' => ['T-Shirt', 'Polo Shirt', 'Jeans', 'Hoodie', 'Jacket', 'Shorts', 'Dress Shirt', 'Sweatpants', 'Windbreaker', 'Cargo Pants', 'Tank Top', 'Sweater'],
            'variants' => ['Slim Fit', 'Regular Fit', 'Oversized', 'Classic', 'Vintage', 'Stretch', 'Cotton', 'Premium'],
        ],
        'Home & Kitchen' => [
            'price' => [15, 500],
            'brands' => ['Instant Pot', 'Dyson', 'KitchenAid', 'Ninja', 'Cuisinart', 'Philips', 'Tefal', 'Oster', 'Breville', 'Hamilton Beach'],
            'items' => ['Air Fryer', 'Blender', 'Coffee Maker', 'Stand Mixer', 'Vacuum Cleaner', 'Rice Cooker', 'Toaster Oven', 'Food Processor', 'Electric Kettle', 'Slow Cooker', 'Microwave', 'Cookware Set'],
            'variants' => ['Pro', 'Deluxe', 'Plus', 'Compact', 'Digital', 'XL', 'Smart', 'Essential'],
        ],
        'Sports & Outdoors' => [
            'price' => [10, 400],
            'brands' => ['Wilson', 'Spalding', 'Yeti', 'Coleman', 'Garmin', 'Nike', 'Adidas', 'Under Armour', 'The North Face', 'Columbia'],
            'items' => ['Basketball', 'Soccer Ball', 'Yoga Mat', 'Dumbbell Set', 'Camping Tent', 'Sleeping Bag', 'Hiking Backpack', 'Water Bottle', 'Resistance Bands', 'Jump Rope', 'Bike Helmet', 'Fishing Rod'],
            'variants' => ['Pro', 'Elite', 'Sport', 'Outdoor', 'Competition', 'Training', 'Adventure', 'Xtreme'],
        ],
        'Beauty & Personal Care' => [
            'price' => [5, 80],
            'brands' => ['CeraVe', "L'Oréal", 'Neutrogena', 'Olay', 'Dove', 'Nivea', 'Maybelline', 'The Ordinary', 'La Roche-Posay', 'Garnier'],
            'items' => ['Moisturizing Cream', 'Facial Cleanser', 'Sunscreen SPF 50', 'Shampoo', 'Conditioner', 'Body Lotion', 'Serum', 'Lipstick', 'Mascara', 'Face Mask', 'Hand Cream', 'Body Wash'],
            'variants' => ['Hydrating', 'Anti-Aging', 'Sensitive Skin', 'Daily', 'Repair', 'Glow', 'Natural', 'Vitamin C'],
        ],
        'Toys & Games' => [
            'price' => [8, 120],
            'brands' => ['LEGO', 'Hasbro', 'Mattel', 'Nerf', 'Fisher-Price', 'Hot Wheels', 'Barbie', 'Play-Doh', 'Ravensburger', 'Melissa & Doug'],
            'items' => ['Building Set', 'Action Figure', 'Board Game', 'Puzzle', 'Remote Control Car', 'Doll', 'Plush Toy', 'Card Game', 'Blaster', 'Train Set', 'Play Kitchen', 'Art Set'],
            'variants' => ['Deluxe', 'Junior', 'Classic', 'Mega', 'Ultimate', 'Family Edition', 'Collector', 'Travel'],
        ],
    ];

    private const BOOK_TITLES = [
        'The Great Gatsby', 'To Kill a Mockingbird', '1984', 'Pride and Prejudice',
        'The Catcher in the Rye', 'The Hobbit', "Harry Potter and the Sorcerer's Stone",
        'The Lord of the Rings', 'Brave New World', 'The Alchemist', 'Sapiens',
        'Atomic Habits', 'The Silent Patient', 'Educated', 'Becoming',
        'The Midnight Library', 'Project Hail Mary', 'Dune', 'The Hunger Games',
        'Gone Girl', 'The Da Vinci Code', 'A Brief History of Time',
        'Thinking, Fast and Slow', 'The Subtle Art of Not Giving a F*ck', 'Circe',
        'The Name of the Wind', 'Where the Crawdads Sing', 'The Song of Achilles',
        'Klara and the Sun', 'The Seven Husbands of Evelyn Hugo',
    ];

    private const BOOK_FORMATS = ['Hardcover', 'Paperback', 'Kindle Edition'];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = fake();

        // 1. Categories — real category names
        $categories = collect(array_keys(self::CATEGORY_DATA))
            ->map(fn ($name) => Category::firstOrCreate(
                ['name' => $name],
                ['description' => "{$name} products"]
            ));

        // 2. Products — up to 2,000 real products, evenly spread across categories
        $products = collect();

        for ($i = 0; Product::count() < self::PRODUCT_TARGET; $i++) {
            $category = $categories->get($i % $categories->count());
            $batchSize = min(250, self::PRODUCT_TARGET - Product::count());
            [$min, $max] = self::CATEGORY_DATA[$category->name]['price'];

            $products = $products->merge(
                Product::factory($batchSize)
                    ->for($category)
                    ->state(fn () => [
                        'name' => self::productNameFor($category->name, $faker),
                        'price' => $faker->randomFloat(2, $min, $max),
                        'created_at' => $faker->dateTimeBetween('-1 year', 'now'),
                    ])
                    ->create()
            );
        }

        // 3. Users
        $users = User::count() ? User::all() : User::factory(20)->create();

        // 4. Addresses — each user gets 1–2 addresses.
        if (Address::count() === 0) {
            $users->each(function ($user) {
                Address::factory(rand(1, 2))
                    ->for($user)
                    ->create();
            });
        }

        // 5. Orders — each user gets 0–5 orders.
        if (Order::count() === 0) {
            $orders = $users->flatMap(function ($user) {
                return Order::factory(rand(0, 5))
                    ->for($user)
                    ->create();
            });

            // 6. Order Products — each order gets 1–4 different products.
            $orders->each(function ($order) use ($products) {
                $orderProducts = $products->random(min(rand(1, 4), $products->count()));

                foreach ($orderProducts as $product) {
                    OrderProduct::factory()
                        ->for($order)
                        ->for($product)
                        ->create();
                }
            });
        }

        // 7. Reviews — each product gets 0–8 reviews from different random users.
        if (Review::count() === 0) {
            $products->each(function ($product) use ($users) {
                $reviewers = $users->random(rand(0, min(8, $users->count())));

                foreach ($reviewers as $user) {
                    Review::factory()
                        ->for($user)
                        ->for($product)
                        ->create();
                }
            });
        }
    }

    private static function productNameFor(string $category, Generator $faker): string
    {
        if ($category === 'Books') {
            return sprintf(
                '%s (%s)',
                $faker->randomElement(self::BOOK_TITLES),
                $faker->randomElement(self::BOOK_FORMATS)
            );
        }

        $data = self::CATEGORY_DATA[$category];

        return sprintf(
            '%s %s %s',
            $faker->randomElement($data['brands']),
            $faker->randomElement($data['items']),
            $faker->randomElement($data['variants'])
        );
    }
}
