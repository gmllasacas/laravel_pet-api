<?php

namespace App\Http\Controllers\api\v1;

use App\Exceptions\CouldNotUpdateAPetException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetProfileRequest;
use App\Http\Requests\UpdatePetProfileRequest;
use App\Http\Requests\UpdatePetExperienceRequest;
use App\Http\Requests\UpdatePetPreVisitPlanRequest;
use App\Http\Requests\StorePetPreVisitPlanRequest;
use App\Http\Resources\PetProfileCollection;
use App\Http\Resources\PetProfileResource;
use App\Models\Pet;
use App\Models\PetPreVisitPlan;
use App\Models\Location;
use App\Repositories\PetRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PDF;
use Symfony\Component\Stopwatch\Stopwatch;

class PetController extends Controller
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
     * List of pet profiles
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return (new PetProfileCollection($request->user()->pets))->response()->setStatusCode(200);
    }

    /**
     * Create a new pet profile
     *
     * A pet profile is created nad the current user is set as
     * the pet parent.
     *
     * @param StorePetProfileRequest $request
     *
     * @return JsonResponse
     */
    public function store(StorePetProfileRequest $request): JsonResponse
    {
        try {
            $pet_id = $this->pet_repository->create(array_merge(
                [
                    'user_id' => $request->user()->id,
                    'ezyvet_contact_id' => $request->user()->ezyvet_contact_id
                ],
                $request->input()
            ));

            return response()->json(
                [
                    'message'   => "Your pet's profile has been created.",
                    'pet_id'    => $pet_id
                ],
                200
            );
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Get a specific pet profile
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $pet_id): JsonResponse
    {
        $stopwatch = new Stopwatch();
        $stopwatch->start('get_pet');

        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        $get_pet_time = $stopwatch->stop('get_pet');
        Log::info(
            "/pet/pet_id execution time, " .
            "description: Get pet from db, " .
            "duration: " . $get_pet_time->getDuration() . "ms"
        );

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        $stopwatch->start('get_pet_profile_resource');

        $pet_profile_resource = new PetProfileResource($pet);
        $response = ($pet_profile_resource)->response()->setStatusCode(200);

        $get_pet_profile_resource_time = $stopwatch->stop('get_pet_profile_resource');
        Log::info(
            "/pet/pet_id execution time, " .
            "description: Get pet profile laravel resource, " .
            "duration: " . $get_pet_profile_resource_time->getDuration() . "ms"
        );

        return $response;
    }

    /**
     * Update a specific pet profile
     *
     * @param UpdatePetProfileRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function update(UpdatePetProfileRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet profile not found'], 404);
            }

            $this->pet_repository->setPet($pet);

            $this->pet_repository->update($request->input());

            return response()->json(['message' => "Pet profile updated successfully"], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Update a specific pet profile
     *
     * @param UpdatePetExperienceRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function updateExperience(UpdatePetExperienceRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet profile not found'], 404);
            }

            $notes = json_decode($pet->notes, true);
            if (is_array($notes) && array_key_exists('experience_questions', $notes) && $notes['experience_questions'] != '') {
                return response()->json(['message' => 'Pet experience already set'], 409);
            }

            $this->pet_repository->setPet($pet);

            $this->pet_repository->updateExperience($request->input());

            return response()->json(['message' => "Pet experience updated successfully"], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Get a specific pet pre-visit plan
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function showPreVisitPlan(Request $request, int $pet_id): JsonResponse
    {

        $previsit_plan = PetPreVisitPlan::where('pet_id', $pet_id)->first();

        if (!$previsit_plan) {
            return response()->json(['message' => 'Pet pre-visit plan not found'], 404);
        }

        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        $this->pet_repository->setPet($pet);
        $pet_previsit_plan = $this->pet_repository->getPreVisitPlan(array_merge(
            [
                'id' => $previsit_plan->id,
                'ezyvet_communication_id' => $previsit_plan->ezyvet_communication_id,
            ],
            $request->input()
        ));

        return response()->json(['data' => $pet_previsit_plan], 200);
    }

    /**
     * Create a pet pre-visit plan
     *
     * @param StorePetPreVisitPlanRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function storePreVisitPlan(StorePetPreVisitPlanRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet profile not found'], 404);
            }

            $pre_visit_plan = Pet::find($pet_id)->pre_visit_plan;

            if (!empty($pre_visit_plan) && $pre_visit_plan->count() > 0) {
                return response()->json(['message' => 'Pet pre-visit plan already created'], 409);
            }

            $this->pet_repository->setPet($pet);
            $pre_visit_id = $this->pet_repository->createPreVisitPlan(array_merge(
                [
                    'ezyvet_animal_id' => $pet->ezyvet_animal_id,
                    'active' => 1
                ],
                $request->input()
            ));

            return response()->json(
                [
                    'message'   => "Pet pre-visit plan created successfully.",
                    'pre_visit_plan_id'    => $pre_visit_id
                ],
                200
            );
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Update a pet pre-visit plan
     *
     * @param UpdatePetPreVisitPlanRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function updatePreVisitPlan(UpdatePetPreVisitPlanRequest $request, int $pet_id): JsonResponse
    {
        try {
            $previsit_plan = PetPreVisitPlan::where('pet_id', $pet_id)->first();

            if (!$previsit_plan) {
                return response()->json(['message' => 'Pet pre-visit plan not found'], 404);
            }

            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet profile not found'], 404);
            }

            $this->pet_repository->setPet($pet);
            $this->pet_repository->updatePreVisitPlan(array_merge(
                [
                    'id' => $previsit_plan->id,
                    'ezyvet_communication_id' => $previsit_plan->ezyvet_communication_id,
                    'ezyvet_animal_id' => $pet->ezyvet_animal_id
                ],
                $request->input()
            ));

            return response()->json(['message' => "Pet pre-visit plan updated successfully."], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Generate and download a pdf file for the pet pre-visit plan
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     *
     * @throws \App\Exceptions\CouldNotGetVisitSummaryDataForPDF
     */
    public function downloadPreVisitPlan(Request $request, int $pet_id)
    {

        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        $previsit_plan = PetPreVisitPlan::where('pet_id', $pet_id)->first();

        if (!$previsit_plan) {
            return response()->json(['message' => 'Pet pre-visit plan not found'], 404);
        }

        $this->pet_repository->setPet($pet);
        $pet_previsit_plan = $this->pet_repository->getPreVisitPlan(array_merge(
            [
                'id' => $previsit_plan->id,
                'ezyvet_communication_id' => $previsit_plan->ezyvet_communication_id,
            ],
            $request->input()
        ));

        // Currently just one location
        $location = Location::where('active', true)->first();
        $pet_previsit_plan['location'] = $location->primary_address . ', ' .
                    $location->name . ', ' .
                    $location->city . ', ' .
                    $location->state . ' ' .
                    $location->zip_code;

        $pdf = PDF::loadView('pre-visit.pdf-pre-visit', $pet_previsit_plan);
        $pdf->setOptions([
            'dpi' => 300,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        $pdf->setPaper('letter');

        return $pdf->download('pdf_file.pdf');
    }
}
