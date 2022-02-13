<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetInsuranceRequest;
use App\Http\Resources\PetInsuranceResource;
use App\Models\PetInsurance;
use App\Repositories\PetRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetInsuranceController extends Controller
{
    /**
     * @var PetRepository
     */
    protected $pet_repository;

    /**
     * PetController constructor.
     *
     * @param PetRepository $pet_repository
     */
    public function __construct(PetRepository $pet_repository)
    {
        $this->pet_repository = $pet_repository;
    }

    /**
     * Create a new pet insurance
     *
     * @param StorePetInsuranceRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function store(StorePetInsuranceRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

            $current_insurance = $pet->currentInsurance();

            if ($current_insurance) {
                return response()->json(['message' => 'Pet already has an active insurance'], 409);
            }

            $this->pet_repository->setPet($pet);
            $insurance = $this->pet_repository->addInsurance($request->input());

            return response()->json(
                [
                    'message'       => 'Pet insurance created successfully',
                    'insurance_id'  => $insurance->id
                ],
                200
            );

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Return the current insurance info for a pet
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

            $current_insurance = $pet->currentInsurance();

            if (!$current_insurance) {
                return response()->json(['message' => 'Insurance not found'], 404);
            }

            return (
                new PetInsuranceResource($current_insurance)
            )->response()->setStatusCode(200);

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Update the pet insurance info
     *
     * @param StorePetInsuranceRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function update(StorePetInsuranceRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

            $current_insurance = $pet->currentInsurance();

            if (!$current_insurance) {
                return response()->json(['message' => 'Insurance not found'], 404);
            }

            $this->pet_repository->setPet($pet);
            $this->pet_repository->updateInsurance($request->input());

            return response()->json(
                [
                    'message'       => 'Pet insurance updated successfully',
                    'insurance_id'  => $current_insurance->id
                ],
                200
            );

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Set active false for the current insurance for a pet
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function delete(Request $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

            $current_insurance = $pet->currentInsurance();

            if (!$current_insurance) {
                return response()->json(['message' => 'Insurance not found'], 404);
            }

            $this->pet_repository->setPet($pet);
            $this->pet_repository->deleteInsurance();

            return response()->json(
                [
                    'message'       => 'Pet insurance deleted successfully'
                ],
                200
            );

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
