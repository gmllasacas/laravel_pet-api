<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            DB::table('locations')->truncate();
            DB::table('location_weekdays')->truncate();
            DB::table('location_open_hours_special_cases')->truncate();

            $location = Location::create(
                [
                    'name'              => 'Carmel Valley - Pacific Highlands Ranch',
                    'primary_address'   => '5980 Village Way B104',
                    'city'              => 'San Diego',
                    'state_code'        => 'CA',
                    'zip_code'          => '92130',
                    'timezone'          => 'America/Los_Angeles',
                    'phone_number'      => '8588757500',
                ]
            );

            DB::table('location_weekdays')->insert([
                [
                    'location_id' => $location->id,
                    'name' => 'Monday',
                    'abbreviation' => 'Mon',
                    'open_hours' => '8:00-17:45',
                ],
                [
                    'location_id' => $location->id,
                    'name' => 'Tuesday',
                    'abbreviation' => 'Tue',
                    'open_hours' => '8:00-17:45',
                ],
                [
                    'location_id' => $location->id,
                    'name' => 'Wednesday',
                    'abbreviation' => 'Wed',
                    'open_hours' => '8:00-17:45',
                ],
                [
                    'location_id' => $location->id,
                    'name' => 'Thursday',
                    'abbreviation' => 'Thu',
                    'open_hours' => '8:00-17:45',
                ],
                [
                    'location_id' => $location->id,
                    'name' => 'Friday',
                    'abbreviation' => 'Fri',
                    'open_hours' => '8:00-17:45',
                ],
                [
                    'location_id' => $location->id,
                    'name' => 'Saturday',
                    'abbreviation' => 'Sat',
                    'open_hours' => '8:00-16:00',
                ],
            ]);

//            DB::table('location_open_hours_special_cases')->insert([
//                [
//                    'location_id' => $location->id,
//                    'name' => 'Saturday',
//                    'date' => '2022-05-30',
//                    'open_hours' => null,
//                    'closed' => true,
//                ],
//            ]);

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
