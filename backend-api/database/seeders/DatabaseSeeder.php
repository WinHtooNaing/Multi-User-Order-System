<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'winhtoonaing2003@gmail.com',
        ], [
            'name' => 'Win Htoo naing',
            'password' => 'phamana252313',
        ]);

        User::query()->updateOrCreate([
            'email' => 'mooktuu@gmail.com',
        ], [
            'name' => 'Mooktuu',
            'password' => 'mooktuu252313',
        ]);

        $products = [
            ['name' => 'Starter Kit', 'price' => 49, 'stock' => 15],
            ['name' => 'Growth Plan', 'price' => 99, 'stock' => 10],
            ['name' => 'Enterprise Pack', 'price' => 199, 'stock' => 5],
            ['name' => 'Analytics Add-on', 'price' => 29, 'stock' => 20],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate([
                'name' => $product['name'],
            ], $product);
        }
    }
}
