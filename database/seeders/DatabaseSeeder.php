<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User 2',
            'email' => 'test2@example.com',
        ]);

        DB::table('products')->insert([
            ['name' => 'Wireless Headphones', 'description' => 'High-quality noise-canceling wireless headphones with 30-hour battery life', 'price' => 149.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'USB-C Cable', 'description' => 'Fast charging USB-C cable, 6ft length, compatible with all devices', 'price' => 12.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Portable SSD', 'description' => '1TB portable solid-state drive with USB 3.1 interface', 'price' => 99.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mechanical Keyboard', 'description' => 'RGB backlit mechanical keyboard with Cherry MX switches', 'price' => 129.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wireless Mouse', 'description' => 'Ergonomic wireless mouse with precision tracking and 12-month battery', 'price' => 34.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Monitor Stand', 'description' => 'Adjustable monitor stand with storage drawer, supports up to 27" displays', 'price' => 49.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Webcam 4K', 'description' => '4K Ultra HD webcam with auto-focus and built-in stereo microphone', 'price' => 79.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Desk Lamp LED', 'description' => 'Dimmable LED desk lamp with USB charging port and touch controls', 'price' => 39.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Phone Stand', 'description' => 'Universal phone stand with adjustable viewing angles and non-slip base', 'price' => 19.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'HDMI Cable 2.1', 'description' => '8K HDMI 2.1 cable, 10ft length, supports 4K@120Hz', 'price' => 24.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'USB Hub 3.0', 'description' => '7-port USB 3.0 hub with individual switches and power adapter', 'price' => 44.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Screen Protector', 'description' => 'Tempered glass screen protector with anti-glare coating', 'price' => 14.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laptop Backpack', 'description' => 'Water-resistant laptop backpack with multiple compartments, fits up to 17" laptops', 'price' => 59.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wireless Charger', 'description' => '15W fast wireless charger for Qi-enabled devices', 'price' => 29.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Power Bank 20000mAh', 'description' => '20000mAh portable power bank with dual USB-C ports and LED display', 'price' => 39.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laptop Stand', 'description' => 'Aluminum adjustable laptop stand for improved ergonomics and cooling', 'price' => 54.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'External Hard Drive', 'description' => '2TB external hard drive with USB 3.0, backup software included', 'price' => 69.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cable Management Kit', 'description' => 'Cable organizer with clips, ties, and sleeves for desk cable management', 'price' => 16.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bluetooth Speaker', 'description' => 'Portable Bluetooth speaker with 360-degree sound and 12-hour battery', 'price' => 69.99, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'USB Flash Drive 256GB', 'description' => '256GB USB 3.1 flash drive with hardware encryption', 'price' => 44.99, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
