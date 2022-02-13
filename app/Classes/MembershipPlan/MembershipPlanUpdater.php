<?php


namespace App\Classes\MembershipPlan;


use App\Classes\EzyVet\EzyVetClient;
use App\Models\PetMembershipPlan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MembershipPlanUpdater
{
    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * MembershipPlanUpdater constructor.
     *
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(EzyVetClient $ezyvet_client)
    {
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Activate plans with init date less or equal to today
     *
     * This inactivate the active plans in order to activate just the
     * plan with the pending status and the right init_date
     *
     * @return void
     */
    public function upgrade()
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $plans = PetMembershipPlan::where('status', 'pending')
                ->where('init_date', '<=', date('Y-m-d'))
                ->get();

            foreach ($plans as $plan) {
                PetMembershipPlan::where('pet_id', $plan->pet_id)
                    ->where('status', 'active')
                    ->update(['status' => 'inactive']);

                $pet = $plan->pet;

                $notes = json_decode($pet->notes, true);

                $notes['membership_plan'] = $plan->membership_plan->name;
                $pet->notes = json_encode($notes);

                $this->ezyvet_client->updateAnimal($pet);

                $pet->save();

                $plan->status = 'active';
                $plan->save();

                echo "Membership plan " . $plan->membership_plan->name . " for pet " . $pet->id . " was set successfully.\r\n";
            }

            DB::connection()->getPdo()->commit();

            Log::info(
                'Membership Plan Updater upgrade plans successfully'
            );

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            Log::error(
                'Membership Plan Updater error upgrading plans, error: ' . $e->getMessage()
            );

            echo $e->getMessage();
        }
    }

    /**
     * Expire plans with exp date less or equal to today
     *
     * This inactivate the active plans with exp_date less or equal than today
     * add basic plan after expire the other plans.
     *
     * @return void
     */
    public function expire()
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $plans = PetMembershipPlan::where('status', 'active')
                ->where('exp_date', '<=', date('Y-m-d'))
                ->get();

            foreach ($plans as $plan) {
                $plan->status = 'inactive';
                $plan->save();

                $pet = $plan->pet;

                // Initial membership plan
                $pet_plan = PetMembershipPlan::create([
                    'pet_id'                => $pet->id,
                    'membership_plan_id'    => 1,
                    'status'                => 'active',
                    'init_date'             => date('Y-m-d'),
                ]);

                $notes = json_decode($pet->notes, true);

                $notes['membership_plan'] = $pet_plan->membership_plan->name;
                $pet->notes = json_encode($notes);

                $this->ezyvet_client->updateAnimal($pet);

                $pet->save();

                echo "Membership plan " . $plan->membership_plan->name . " for pet " . $pet->id . " was expired successfully.\r\n";
            }

            DB::connection()->getPdo()->commit();

            Log::info(
                'Membership Plan Updater expire plans successfully'
            );

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            Log::error(
                'Membership Plan Updater error expiring plans, error: ' . $e->getMessage()
            );

            echo $e->getMessage();
        }
    }
}
