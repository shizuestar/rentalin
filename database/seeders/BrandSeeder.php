<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brand::create([
            'name' => 'Toyota',
            'slug' => 'toyota',
            'country' => 'Jepang',
        ]);
        Brand::create([
            'name' => 'Mitsubishi',
            'slug' => 'mitsubishi',
            'country' => 'Jepang',
        ]);
        Brand::create([
            'name' => 'Honda',
            'slug' => 'honda',
            'country' => 'Jepang',
        ]);
    }
}
