<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Phone::create([
            'category_id' => 1,
            'electronic_id' => 1,
            'name' => 'Iphone 16 pro',
            'price' => 75000.00,
            'code' => 'IP-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 2,
            'electronic_id' => 2,
            'name' => 'Samsung S25 Ultra',
            'price' => 55000.00,
            'code' => 'SG-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 3,
            'electronic_id' => 3,
            'name' => 'Redmi Not 10',
            'price' => 550.00,
            'code' => 'RD-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 4,
            'electronic_id' => 4,
            'name' => 'Nokia',
            'price' => 88000.00,
            'code' => 'NK-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 5,
            'electronic_id' => 4,
            'name' => 'Infinix pro',
            'price' => 25000.00,
            'code' => 'IN-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 6,
            'electronic_id' => 3,
            'name' => 'Vertu',
            'price' => 200000.00,
            'code' => 'V-012530',
        ]);
        \App\Models\Phone::create([
            'category_id' => 7,
            'electronic_id' => 2,
            'name' => 'Xiaomi 17 pro',
            'price' => 77000.00,
            'code' => 'XM-012530',
        ]);
    }
}
