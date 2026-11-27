<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@arisnackhouse.com'],
            [
                'name' => 'Admin Ari Snack House',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // Categories
        $camilan = Category::updateOrCreate(
            ['name' => 'Camilan'],
            [
                'description' => 'Aneka camilan gurih, renyah, dan pedas pilihan untuk menemani aktivitas setiap saat.',
            ]
        );

        $camilanManis = Category::updateOrCreate(
            ['name' => 'Camilan Manis'],
            [
                'description' => 'Camilan manis legit dan cokelat berkualitas yang cocok dinikmati bersama keluarga.',
            ]
        );

        // Sample Products (5 required products with relevant images)
        $products = [
            [
                'category_id' => $camilanManis->id,
                'name' => 'Keripik Pisang',
                'description' => 'Keripik pisang renyah dari pisang kepok pilihan yang diiris tipis dan digoreng keemasan. Memiliki rasa manis gurih alami tanpa pemanis buatan, cocok sebagai teman santai dan oleh-oleh.',
                'price' => 15000,
                'image' => 'products/keripik-pisang.svg',
            ],
            [
                'category_id' => $camilan->id,
                'name' => 'Basreng Pedas',
                'description' => 'Bakso goreng renyah dengan balutan bumbu cabai rawit asli dan daun jeruk segar. Pedasnya nendang, gurih, dan tidak keras saat digigit.',
                'price' => 12000,
                'image' => 'products/basreng-pedas.svg',
            ],
            [
                'category_id' => $camilan->id,
                'name' => 'Makaroni Balado',
                'description' => 'Makaroni goreng krispi dengan bumbu balado khas Nusantara yang gurih, sedikit manis, dan pedas pas di lidah. Kemasan praktis untuk dinikmati kapan saja.',
                'price' => 10000,
                'image' => 'products/makaroni-balado.svg',
            ],
            [
                'category_id' => $camilanManis->id,
                'name' => 'Stik Cokelat',
                'description' => 'Stik biskuit renyah berlapis cokelat pekat premium yang lumer di mulut. Favorit anak-anak hingga dewasa untuk teman belajar dan bekerja.',
                'price' => 13000,
                'image' => 'products/stik-cokelat.svg',
            ],
            [
                'category_id' => $camilan->id,
                'name' => 'Keripik Singkong Keju',
                'description' => 'Irisan singkong pilihan yang tipis dan garing, dipadukan dengan taburan bumbu keju gurih melimpah. Renyahnya tahan lama dan bikin nagih.',
                'price' => 14000,
                'image' => 'products/keripik-singkong-keju.svg',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
