<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Flight;
use Carbon\Carbon;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        $flights = [
            ['DHA', 'DAC', 'CGP', 'Dhaka', 'Chittagong', 'Biman Bangladesh'],
            ['BSB', 'DAC', 'ZYL', 'Dhaka', 'Sylhet',     'US-Bangla Airlines'],
            ['NVR', 'CGP', 'DAC', 'Chittagong', 'Dhaka', 'Novoair'],
            ['BSC', 'DAC', 'CXB', 'Dhaka', "Cox's Bazar",'US-Bangla Airlines'],
            ['BIM', 'ZYL', 'DAC', 'Sylhet', 'Dhaka',     'Biman Bangladesh'],
        ];

        foreach ($flights as $i => [$prefix, $from, $to, $origin, $destination, $airline]) {
            Flight::create([
                'flight_number'   => $prefix . rand(100, 999),
                'origin'          => $origin,
                'destination'     => $destination,
                'departure_time'  => Carbon::now()->addDays($i + 1)->setTime(rand(6, 20), rand(0, 5) * 10),
                'arrival_time'    => Carbon::now()->addDays($i + 1)->setTime(rand(6, 20) + 1, rand(0, 5) * 10),
                'price'           => rand(2500, 15000),
                'total_seats'     => 150,
                'available_seats' => rand(20, 120),
                'airline'         => $airline,
                'status'          => 'scheduled',
            ]);
        }
    }
}
