<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Car::create([
            'category_id' => 1,
            'brand_id' => 2,
            'car_code' => 'M1232',
            'model' => 'Brio',
            'color' => 'Putih',
            'year' => 2020,
            'transamission' => 'automatic',
            'plate_number' => 'AD 9832 BB',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime quam provident et minus harum dignissimos?',
            'status' => 'available',
            'price' => 180000,
            'image' => 'suv.png',
        ]);
        Car::create([
            'category_id' => 2,
            'brand_id' => 1,
            'car_code' => 'M1290',
            'model' => 'Brio',
            'color' => 'Hitam',
            'year' => 2021,
            'transamission' => 'automatic',
            'plate_number' => 'AD 9772 BB',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime quam provident et minus harum dignissimos?',
            'status' => 'available',
            'price' => 200000,
            'image' => 'suv.png',
        ]);
        Car::create([
            'category_id' => 3,
            'brand_id' => 1,
            'car_code' => 'M1442',
            'model' => 'Avanza',
            'color' => 'Kuning',
            'year' => 2013,
            'transamission' => 'automatic',
            'plate_number' => 'AD 9982 BB',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime quam provident et minus harum dignissimos?',
            'status' => 'available',
            'price' => 160000,
            'image' => 'suv.png',
        ]);
        Car::create([
            'category_id' => 3,
            'brand_id' => 3,
            'car_code' => 'M1333',
            'model' => 'Cargo',
            'color' => 'Putih',
            'year' => 2018,
            'transamission' => 'manual',
            'plate_number' => 'AD 9532 BB',
            'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime quam provident et minus harum dignissimos?',
            'status' => 'available',
            'price' => 140000,
            'image' => 'suv.png',
        ]);
    }
}
