<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ElectronicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = [
            ['name' => 'Eska Mobil', 'address' => 'Optowoy', 'rating' => 5.0, 'phone_number' => 64160301],
            ['name' => 'Hamza Mobile', 'address' => 'Optowoy', 'rating' => 5.0, 'phone_number' => 65121111],
            ['name' => 'BB Group', 'address' => 'Ors Bazar', 'rating' => 4.3, 'phone_number' => 61152322],
            ['name' => 'Simurg', 'address' => 'Cvsenko', 'rating' => 3.6, 'phone_number' => 6589626],        
        ];

        foreach ($electronics as $electronic) {
            \App\Models\Electronic::create([
                'name'=> $electronic['name'],
                'address'=> $electronic['address'],
                'rating'=> $electronic['rating'],
                'phone_number'=> $electronic['phone_number'],
            ]);
        }
    }
}
