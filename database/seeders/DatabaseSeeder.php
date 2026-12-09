<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Demo',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'Electronics', 'color' => '#f59e0b', 'description' => 'Smartphones, tablets, and daily tech essentials.'],
            ['name' => 'Wearables', 'color' => '#10b981', 'description' => 'Smartwatches, fitness bands, and rings.'],
            ['name' => 'Workspace', 'color' => '#3b82f6', 'description' => 'Mechanical keyboards, mice, and desk setups.'],
            ['name' => 'Audio', 'color' => '#8b5cf6', 'description' => 'Headphones, IEMs, and wireless speakers.'],
            ['name' => 'Accessories', 'color' => '#ec4899', 'description' => 'Cables, GaN chargers, and protective sleeves.'],
            ['name' => 'Smart Home', 'color' => '#06b6d4', 'description' => 'Smart lighting, sensors, and hubs.'],
        ];

        $categories = collect($categoriesData)->map(function (array $item, int $index): Category {
            return Category::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'description' => $item['description'],
                'color' => $item['color'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        });

        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Bali', 'Medan', 'Makassar', 'Semarang'];
        $segments = ['vip', 'regular', 'regular', 'new'];

        $customers = collect();
        for ($i = 1; $i <= 20; $i++) {
            $name = fake('id_ID')->name();
            $customers->push(Customer::create([
                'name' => $name,
                'email' => "customer{$i}@example.com",
                'phone' => fake('id_ID')->phoneNumber(),
                'company' => $i % 3 === 0 ? fake()->company() : null,
                'city' => $cities[array_rand($cities)],
                'country' => 'Indonesia',
                'segment' => $segments[array_rand($segments)],
                'total_spent' => rand(5, 80) * 150000,
                'is_verified' => $i % 4 !== 0,
                'notes' => $i % 2 === 0 ? 'Preferensi pengiriman kurir instan / same-day.' : null,
            ]));
        }

        $productNames = [
            'Keychron Q1 Pro Mechanical Keyboard',
            'Sony WH-1000XM5 Wireless Headphones',
            'Logitech MX Master 3S Mouse',
            'Anker Prime 100W GaN Charger',
            'Apple Watch Ultra Titanium Band',
            'BenQ ScreenBar Halo Monitor Light',
            'Moondrop Chu II IEM Earphones',
            'UGREEN MagSafe Power Bank 10000mAh',
            'Elgato Stream Deck MK.2',
            'Philips Hue Play Gradient Lightstrip',
            'Nuphy Air75 V2 Low-Profile Keyboard',
            'Sennheiser Momentum 4 Wireless',
            'Orbitkey Desk Mat Slim',
            'Samsung T7 Shield 2TB SSD',
            'Garmin Forerunner 265 Smartwatch',
            'Peak Design Tech Pouch',
            'Belkin 3-in-1 MagSafe Charger',
            'Audio-Technica AT2020USB-X Mic',
        ];

        $products = collect($productNames)->map(function (string $name, int $index) use ($categories): Product {
            $category = $categories[$index % $categories->count()];
            $statuses = ['active', 'active', 'active', 'draft', 'archived'];

            return Product::create([
                'category_id' => $category->id,
                'name' => $name,
                'sku' => 'SKU-' . str_pad((string) ($index + 101), 4, '0', STR_PAD_LEFT),
                'price' => rand(3, 45) * 100000,
                'stock' => $index % 5 === 0 ? rand(1, 4) : rand(8, 60),
                'status' => $statuses[$index % count($statuses)],
                'is_featured' => $index % 3 === 0,
                'tags' => ['wireless', 'desk-setup', strtolower($category->name)],
                'variants' => [
                    ['name' => 'Space Black', 'size' => 'Standard', 'extra_price' => 0],
                    ['name' => 'Silver Mist', 'size' => 'Pro Edition', 'extra_price' => 150000],
                ],
                'specs' => [
                    'Warranty' => '1 Year Official',
                    'Weight' => rand(120, 950) . 'g',
                    'Connectivity' => 'USB-C / Bluetooth 5.3',
                ],
                'description' => '<p>Produk demo untuk menguji tampilan detail, rich text, dan form responsif di Filament v5 pada layar mobile maupun desktop.</p>',
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        });

        $orderStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentMethods = ['bank_transfer', 'credit_card', 'e_wallet', 'cod'];

        for ($i = 1; $i <= 28; $i++) {
            $customer = $customers->random();
            $status = $orderStatuses[array_rand($orderStatuses)];
            $shipping = rand(1, 4) * 15000;
            $orderedAt = now()->subDays(rand(0, 6))->subHours(rand(0, 23));

            $order = Order::create([
                'customer_id' => $customer->id,
                'order_number' => 'ORD-' . str_pad((string) (1000 + $i), 4, '0', STR_PAD_LEFT),
                'status' => $status,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'subtotal' => 0,
                'shipping_cost' => $shipping,
                'total' => 0,
                'shipping_address' => fake('id_ID')->streetAddress() . ', ' . ($customer->city ?? 'Jakarta'),
                'notes' => $i % 3 === 0 ? 'Tolong packing bubble wrap tebal.' : null,
                'ordered_at' => $orderedAt,
            ]);

            $itemCount = rand(1, 3);
            $subtotal = 0;

            foreach ($products->random($itemCount) as $product) {
                $qty = rand(1, 3);
                $lineTotal = (float) $product->price * $qty;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                    'total_price' => $lineTotal,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal + $shipping,
            ]);
        }

        Notification::make()
            ->title('Selamat datang di Filament v5 Mobile Lab!')
            ->body('Coba buka panel ini dari DevTools mobile (375px / 390px) atau langsung dari HP.')
            ->success()
            ->sendToDatabase($admin);

        Notification::make()
            ->title('5 Order Pending Menunggu Konfirmasi')
            ->body('Buka menu Orders lalu coba slide-over action & filter tabs di mobile.')
            ->warning()
            ->sendToDatabase($admin);
    }
}
