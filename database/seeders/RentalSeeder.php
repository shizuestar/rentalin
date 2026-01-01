<?php

namespace Database\Seeders;

use App\Models\Rental;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rental::create([
            'car_id' => 1,
            'customer_id' => 1,
            'staff_id' => 2,
            'rental_code' => 'TRX-' . date_format(now(), 'md') . Str::upper(Str::random(5)),
            'rent_date' => Carbon::now()->subDays(5),
            'return_date' => Carbon::now()->subDays(2),
            'amount' => 120000,
            'status' => 'rented',
        ]);
        Rental::create([
            'car_id' => 2,
            'customer_id' => 3,
            'staff_id' => 2,
            'rental_code' => 'TRX-' . date_format(now(), 'md') . Str::upper(Str::random(5)),
            'rent_date' => Carbon::now()->subDays(5),
            'return_date' => Carbon::now(),
            'amount' => 160000,
            'status' => 'rented',
        ]);
    }
}
