<?php

namespace App\Http\Controllers\api\v1;

use App\Exceptions\TransactionDeclinedException;
use App\Exceptions\VaultNotAvailableInPayJunctionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetMembershipPlanRequest;
use App\Http\Resources\PetMembershipPlanCollection;
use App\Models\MembershipPlan;
use App\Models\PetMembershipPlan;
use App\Repositories\PetRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetMembershipPlanController extends Controller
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
     * List membership plans history by pet
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function index(Request $request, int $pet_id): JsonResponse
    {
        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        return (new PetMembershipPlanCollection($pet->membership_plans))->response()->setStatusCode(200);
    }

    /**
     * Add a new member plan for the pet
     *
     * @param StorePetMembershipPlanRequest $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function store(StorePetMembershipPlanRequest $request, int $pet_id): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet profile not found'], 404);
            }

            $payment_method = $request->user()->payment_methods->where('id', $request->payment_method_id)->first();

            if (!$payment_method) {
                return response()->json(['message' => 'Payment method not found'], 404);
            }

            $membership_plan = MembershipPlan::find($request->membership_plan_id);
            $init_date = date("Y-m-d");

            $this->pet_repository->setPet($pet);
            $this->pet_repository->updateMembershipPlan(
                $membership_plan->id,
                (doubleval($membership_plan->annual_price)),
                $init_date,
                $payment_method
            );

            return response()->json(['message' => 'The pet membership plan has been updated.'], 200);

        } catch (TransactionDeclinedException $e) {
            return response()->json(['message' => 'Transaction declined'], 406);

        } catch (VaultNotAvailableInPayJunctionException $e) {
            return response()->json(
                ['message' => 'Payment method error. Try with a different card, or create a new one']
                , 404
            );

        }  catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
