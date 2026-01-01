<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Joko Santoso',
            'phone' => '087645227765',
            'address' => 'Jalan Kemuning No 4 Karanganyar',
            'no_ktp' => '00219829189',
        ]);
        Customer::create([
            'name' => 'Anton',
            'phone' => '08645227765',
            'address' => 'Jalan Kemuning No 3 Karanganyar',
            'no_ktp' => '00219829165',
        ]);
        Customer::create([
            'name' => 'Yudi Sanjaya',
            'phone' => '087645227675',
            'address' => 'Jalan Kemuning No 09 Karanganyar',
            'no_ktp' => '00219829187',
        ]);
        Customer::create([
            'name' => 'Yati',
            'phone' => '065645227765',
            'address' => 'Jalan Kemuning No 8 Karanganyar',
            'no_ktp' => '00219829143',
        ]);
    }
}
