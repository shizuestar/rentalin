<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'SUV',
            'slug' => 'suv',
        ]);
        Category::create([
            'name' => 'Pickup',
            'slug' => 'pickup',
        ]);
        Category::create([
            'name' => 'Sport',
            'slug' => 'sport',
        ]);
        Category::create([
            'name' => 'SAV',
            'slug' => 'sav',
        ]);
    }
}
