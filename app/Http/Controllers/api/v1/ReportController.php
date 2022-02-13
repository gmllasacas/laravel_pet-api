<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MakeReportRequest;
use App\Http\Requests\TotalPetsReportRequest;
use App\Http\Requests\TotalMembershipsReportRequest;
use App\Http\Requests\TotalAppointmentsReportRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Location;
use Illuminate\Support\Arr;

class ReportController extends Controller
{
    /**
     * Total Pet Parents
     *
     * @param MakeReportRequest $request
     *
     * @return JsonResponse
     */
    public function totalPetParents(MakeReportRequest $request): JsonResponse
    {
        try {
            $start_at = $request->start_at;
            $end_at = $request->end_at;

            $query =
            "   SELECT 
                    CONCAT(users.first_name,' ',users.last_name) as 'name',
                    users.email,
                    users.phone_number,
                    users.created_at
                FROM users
                WHERE users.created_at <= '$end_at' AND users.created_at >= '$start_at'
                AND users.role = 'pet_parent'
            ";

            $data = collect(DB::select(DB::raw($query)));

            $result = [
                'count' =>
                    [
                        'total' => $data->count()
                    ],
                'data' => $data
            ];

            return response()->json(['data' => $result], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Total Pets
     *
     * @param TotalPetsReportRequest $request
     *
     * @return JsonResponse
     */
    public function totalPets(TotalPetsReportRequest $request): JsonResponse
    {
        try {
            $start_at = $request->start_at;
            $end_at = $request->end_at;
            $specie_id = $request->specie_id ?? '';

            $query =
            "   SELECT 
                    pets.ezyvet_animal_code as ezyvet_id,
                    pets.name as pet,
                    pet_species.name as species,
                    pet_breeds.name as breed,
                    pet_sexes.name as gender,
                    pets.created_at
                FROM pets
                INNER JOIN pet_species ON pet_species.id = pets.pet_specie_id
                INNER JOIN pet_breeds ON pet_breeds.id = pets.pet_breed_id
                INNER JOIN pet_sexes ON pet_sexes.id = pets.pet_sex_id
                WHERE pets.created_at <= '$end_at' AND pets.created_at >= '$start_at'
            ";

            $query .= ($specie_id ? "AND pets.pet_specie_id = $specie_id" : "");

            $data = collect(DB::select(DB::raw($query)));

            $count = $data->countBy(function ($item) {
                return $item->species;
            });

            $result = [
                'count' =>
                    [
                        array_merge(
                            [
                                'total' => $data->count()
                            ],
                            [
                                'species' => json_decode($count, true)
                            ],
                        )
                    ],
                'data' => $data
            ];

            return response()->json(['data' => $result], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Total Appointments
     *
     * @param TotalAppointmentsReportRequest $request
     *
     * @return JsonResponse
     */
    public function totalAppointments(TotalAppointmentsReportRequest $request): JsonResponse
    {
        try {
            // Currently just one location
            //$location = Location::where('active', true)->first();

            //$start_at = strtotime($request->start_at . ' ' . $location->timezone);
            //$end_at = strtotime($request->end_at . ' ' . $location->timezone);
            $start_at = $request->start_at;
            $end_at = $request->end_at;
            $status_id = $request->status_id ?? '';
            $type_id = $request->type_id ?? '';

            $query =
            "   SELECT 
                    appointments.type_id,
                    appointment_types.name as 'visit_type',
                    appointment_statuses.name as 'appointment_status',
                    appointments.cancel,
                    pets.ezyvet_animal_code as ezyvet_id,
                    pets.name as pet,
                    appointments.created_at
                FROM appointments
                INNER JOIN pets ON pets.id = appointments.pet_id
                INNER JOIN appointment_statuses ON appointment_statuses.id = appointments.status_id
                INNER JOIN appointment_types ON appointment_types.id = appointments.type_id
                WHERE appointments.created_at <= '$end_at' AND appointments.created_at >= '$start_at'
            ";

            $query .= ($status_id ? "AND appointments.status_id = $status_id" : "");
            $query .= ($type_id ? "AND appointments.type_id = $type_id" : "");

            $data = collect(DB::select(DB::raw($query)));

            $data = $data->map(function ($item) {
                $item->new = ( $item->type_id == 21 ? 'First appointment' : 'No');
                $item->cancelled = ( $item->cancel == 1 ? 'Yes' : 'No');
                unset($item->cancel);
                unset($item->type_id);
                return $item;
            });

            $count = $data->countBy(function ($item) {
                return $item->visit_type;
            });

            $result = [
                'count' =>
                    [
                        array_merge(
                            [
                                'total' => $data->count()
                            ],
                            [
                                'visit_type' => json_decode($count, true)
                            ],
                        )
                    ],
                'data' => $data
            ];

            return response()->json(['data' => $result], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Total Memberships
     *
     * @param TotalPetsReportRequest $request
     *
     * @return JsonResponse
     */
    public function totalMemberships(TotalMembershipsReportRequest $request): JsonResponse
    {
        try {
            $start_at = $request->start_at;
            $end_at = $request->end_at;
            $membership_plan_id = $request->membership_plan_id ?? '';

            $query =
            "   SELECT 
                    membership_plans.name as 'membership_type',
                    pets.ezyvet_animal_code as ezyvet_id,
                    pets.name as pet,
                    pet_membership_plans.created_at
                FROM pet_membership_plans
                INNER JOIN membership_plans ON membership_plans.id = pet_membership_plans.membership_plan_id
                INNER JOIN pets ON pets.id = pet_membership_plans.pet_id
                WHERE pet_membership_plans.created_at <= '$end_at' AND pet_membership_plans.created_at >= '$start_at'
                AND pet_membership_plans.status = 'active' 
            ";

            $query .= ($membership_plan_id ? "AND pet_membership_plans.membership_plan_id = $membership_plan_id" : "");

            $data = collect(DB::select(DB::raw($query)));

            $count = $data->countBy(function ($item) {
                return $item->membership_type;
            });

            $result = [
                'count' =>
                    [
                        array_merge(
                            [
                                'total' => $data->count()
                            ],
                            [
                                'membership_type' => json_decode($count, true)
                            ],
                        )
                    ],
                'data' => $data
            ];

            return response()->json(['data' => $result], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Subscription Revenue
     *
     * @param TotalPetsReportRequest $request
     *
     * @return JsonResponse
     */
    public function subscriptionRevenue(TotalMembershipsReportRequest $request): JsonResponse
    {
        try {
            $start_at = $request->start_at;
            $end_at = $request->end_at;
            $membership_plan_id = $request->membership_plan_id ?? '';

            $query =
            "   SELECT
                    membership_plans.name as 'membership_type',
                    payment_transactions.amount,
                    pets.ezyvet_animal_code as ezyvet_id,
                    pets.name as pet,
                    pet_membership_plans.created_at
                FROM pet_membership_plans
                INNER JOIN membership_plans ON membership_plans.id = pet_membership_plans.membership_plan_id
                INNER JOIN pets ON pets.id = pet_membership_plans.pet_id
                INNER JOIN payment_transactions 
                    ON payment_transactions.transaction_id = pet_membership_plans.transaction_id 
                    AND payment_transactions.status = 'PAID'
                WHERE pet_membership_plans.created_at <= '$end_at' AND pet_membership_plans.created_at >= '$start_at'
                AND pet_membership_plans.status = 'active' 
            ";

            $query .= ($membership_plan_id ? "AND pet_membership_plans.membership_plan_id = $membership_plan_id" : "");

            $data = collect(DB::select(DB::raw($query)));

            $total_amount_paid = number_format($data->sum('amount'), 2);

            $data = $data->map(function ($item) {
                $item->amount = number_format($item->amount, 2);
                return $item;
            });

            $count = $data->countBy(function ($item) {
                return $item->membership_type;
            });

            $result = [
                'count' =>
                    [
                        array_merge(
                            [
                                'total' => $data->count()
                            ],
                            [
                                'membership_type' => json_decode($count, true)
                            ],
                        )
                    ],
                'total_amount_paid' => $total_amount_paid,
                'data' => $data
            ];

            return response()->json(['data' => $result], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
