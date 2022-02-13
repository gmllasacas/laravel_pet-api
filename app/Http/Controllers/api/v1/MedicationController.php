<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicationCollection;
use App\Http\Resources\MedicationResource;
use App\Repositories\MedicationRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    /**
     * @var MedicationRepository
     */
    protected $med_repository;

    /**
     * MedicationController constructor.
     *
     * @param MedicationRepository $med_repository
     */
    public function __construct(MedicationRepository $med_repository)
    {
        $this->med_repository = $med_repository;
    }

    /**
     * List of pet profiles
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function index(Request $request, int $pet_id): JsonResponse
    {
        $meds = $this->med_repository->listByPet($request->user()->id, $pet_id);
        return (new MedicationCollection($meds))->response()->setStatusCode(200);
    }

    /**
     * Get a specific medication
     *
     * @param Request $request
     * @param int $medication_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $medication_id): JsonResponse
    {
        $med = $this->med_repository->getSpecific($request->user()->id, $medication_id);

        if (!$med) {
            return response()->json(['message' => 'Medication not found'], 404);
        }

        return (
            new MedicationResource($med)
        )->response()->setStatusCode(200);
    }

    /**
     * Request communication
     *
     * @param Request $request
     * @param int $medication_id
     *
     * @return JsonResponse
     */
    public function requestCommunication(Request $request, int $medication_id): JsonResponse
    {
        $med = $this->med_repository->getSpecific($request->user()->id, $medication_id);

        if (!$med) {
            return response()->json(['message' => 'Medication not found'], 404);
        }

        if ($med->requested) {
            return response()->json(['message' => 'Medication already requested'], 409);
        }

        $this->med_repository->setModel($med);
        $this->med_repository->requestCommunication();

        return response()->json(['message' => 'Request created successfully'], 200);
    }
}
