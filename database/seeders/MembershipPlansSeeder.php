<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MembershipPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            DB::table('membership_plans')->truncate();

            MembershipPlan::create([
                'name'                          => config('app.name') . ' Plan',
                'description'                   => 'Healthy adult cats and dogs that typically visit the vet 1x a year.',
                'annual_price'                  => 0,
                'fear_free_experience'          => 'Included',
                'free_app_access'               => 'Included',
                'free_comfort_visits'           => 'Unlimited',
                'free_telehealth'               => 'n/a',
                'free_in_person_exam'           => 'n/a',
                'appointment_turnaround'        => 'As available',
                'core_vaccines'                 => 'Full Price',
                'new_member_kit'                => 'n/a'
            ]);

            MembershipPlan::create([
                'name'                          => config('app.name') . ' Plus',
                'description'                   => 'Puppies, kittens, and pets that typically visit the vet 2–3x a year.',
                'annual_price'                  => 149,
                'fear_free_experience'          => 'Included',
                'free_app_access'               => 'Included',
                'free_comfort_visits'           => 'Unlimited',
                'free_telehealth'               => '1x a year',
                'free_in_person_exam'           => '1x a year',
                'appointment_turnaround'        => 'Guaranteed within 3 Days',
                'core_vaccines'                 => '20% Off',
                'new_member_kit'                => 'Included'
            ]);

            MembershipPlan::create([
                'name'                          => config('app.name') . ' Premium',
                'description'                   => 'Puppies, kittens, aging pets, and pets with chronic conditions, behavioral challenges, allergies, arthritis, endocrine issues, etc. that typically visit the vet over 3x a year.',
                'annual_price'                  => 499,
                'fear_free_experience'          => 'Included',
                'free_app_access'               => 'Included',
                'free_comfort_visits'           => 'Unlimited',
                'free_telehealth'               => 'Unlimited',
                'free_in_person_exam'           => 'Unlimited',
                'appointment_turnaround'        => 'Guaranteed Same Day',
                'core_vaccines'                 => '40% Off',
                'new_member_kit'                => 'Included'
            ]);

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
