<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\PetMembershipPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class PetMembershipPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            $pets = Pet::get();

            foreach ($pets as $pet) {

                if (count($pet->membership_plans) == 0) {
                    PetMembershipPlan::create([
                        'pet_id'                => $pet->id,
                        'membership_plan_id'    => 1,
                        'status'                => 'active',
                        'init_date'             => date('Y-m-d'),
                    ]);
                }

            }

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
