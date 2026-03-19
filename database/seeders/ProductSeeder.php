<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id'   => 1,
            'name'          => 'Mango',
            'price'         => '30000',
            'stock'         => '100',
            'description'   => 'Fresh Mango'
        ]);

        Product::create([
            'category_id'   => 1,
            'name'          => 'Jack fruit',
            'price'         => '35000',
            'stock'         => '100',
            'description'   => 'Fresh Jack fruit'
        ]);

        Product::create([
            'category_id'   => 1,
            'name'          => 'Lychee',
            'price'         => '25000',
            'stock'         => '100',
            'description'   => 'New Lychee'
        ]);

        Product::create([
            'category_id'   => 2,
            'name'          => 'Cherry',
            'price'         => '60000',
            'stock'         => '100',
            'description'   => 'Australian Cherry'
        ]);

        Product::create([
            'category_id'   => 2,
            'name'          => 'Melom',
            'price'         => '50000',
            'stock'         => '100',
            'description'   => 'Australian Melon'
        ]);

        Product::create([
            'category_id'   => 2,
            'name'          => 'Blue Berry',
            'price'         => '90000',
            'stock'         => '50',
            'description'   => 'Australian Blue Berry'
        ]);

        Product::create([
            'category_id'   => 3,
            'name'          => 'Papaya',
            'price'         => '10000',
            'stock'         => '100',
            'description'   => 'Vietnamese fresh papaya'
        ]);

        Product::create([
            'category_id'   => 3,
            'name'          => 'Dragon fruit',
            'price'         => '30000',
            'stock'         => '100',
            'description'   => 'Vietnamese fresh Dragon fruit'
        ]);

        Product::create([
            'category_id'   => 3,
            'name'          => 'Guava',
            'price'         => '35000',
            'stock'         => '100',
            'description'   => 'Vietnamese fresh Guava'
        ]);
    }
}
