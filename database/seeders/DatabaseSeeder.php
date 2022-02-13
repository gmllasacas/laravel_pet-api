<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            USStatesSeeder::class,
            UserSeeder::class,
            PetTraitsSeeder::class,
            LocationsSeeder::class,
            PetCalmingOptionsSeeder::class,
            MembershipPlansSeeder::class
        ]);
    }
}
