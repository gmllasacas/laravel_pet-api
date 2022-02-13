<?php

namespace Database\Seeders;

use App\Models\PetCalmingOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PetCalmingOptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            $pet_calming_options = [
                ['name' => 'General Petting'],
                ['name' => 'Ear Scratches'],
                ['name' => 'Neck Scratches'],
                ['name' => 'Belly Rubs'],
                ['name' => 'Brushing'],
                ['name' => 'Soft Music'],
                ['name' => 'Cozy Blanket'],
                ['name' => 'Low Light'],
            ];

            $pet_calming_options = array_filter($pet_calming_options, function($value)
            {
                return !PetCalmingOption::where('name', $value['name'])->exists();
            });

            DB::table('pet_calming_options')->insert($pet_calming_options);

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
