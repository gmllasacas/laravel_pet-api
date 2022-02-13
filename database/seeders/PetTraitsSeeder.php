<?php

namespace Database\Seeders;

use App\Models\PetTrait;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class PetTraitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            PetTrait::updateOrCreate(['id' => 1], ['id' => 1, 'name' => 'Friendly', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 2], ['id' => 2, 'name' => 'Energetic', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 3], ['id' => 3, 'name' => 'Dominant', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 4], ['id' => 4, 'name' => 'Playful', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 5], ['id' => 5, 'name' => 'Curious', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 6], ['id' => 6, 'name' => 'Calm', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 7], ['id' => 7, 'name' => 'Timid', 'type' => 'new_people']);
            PetTrait::updateOrCreate(['id' => 8], ['id' => 8, 'name' => 'Anxious', 'type' => 'new_people']);

            PetTrait::updateOrCreate(['id' => 9], ['id' => 9, 'name' => 'Friendly', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 10], ['id' => 10, 'name' => 'Energetic', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 11], ['id' => 11, 'name' => 'Dominant', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 12], ['id' => 12, 'name' => 'Playful', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 13], ['id' => 13, 'name' => 'Curious', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 14], ['id' => 14, 'name' => 'Calm', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 15], ['id' => 15, 'name' => 'Timid', 'type' => 'other_animals']);
            PetTrait::updateOrCreate(['id' => 16], ['id' => 16, 'name' => 'Anxious', 'type' => 'other_animals']);

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
