<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Game Code 1',
            'description' => 'This is a description for Game Code 1.',
            'price' => 59.99,
            'platform' => 'PC',
            'region' => 'Global',
        ]);

        Product::create([
            'name' => 'Game Code 2',
            'description' => 'This is a description for Game Code 2.',
            'price' => 49.99,
            'platform' => 'PlayStation',
            'region' => 'US',
        ]);

        Product::create([
            'name' => 'Game Code 3',
            'description' => 'This is a description for Game Code 3.',
            'price' => 39.99,
            'platform' => 'Xbox',
            'region' => 'EU',
        ]);
    }
}
