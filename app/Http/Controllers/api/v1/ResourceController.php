<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetResourceAvailabilityRequest;
use App\Models\AppointmentResource;
use App\Repositories\AppointmentResourceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class ResourceController
 * @package App\Http\Controllers\api\v1
 */
class ResourceController extends Controller
{
    /**
     * @var AppointmentResourceRepository
     */
    protected $resource_repository;

    /**
     * ResourceController constructor.
     *
     * @param AppointmentResourceRepository $resource_repository
     */
    public function __construct(AppointmentResourceRepository $resource_repository)
    {
        $this->resource_repository = $resource_repository;
    }

    /**
     * @param GetResourceAvailabilityRequest $request
     * @param int $resource_id
     *
     * @return JsonResponse
     */
    public function getAvailability(GetResourceAvailabilityRequest $request, int $resource_id): JsonResponse
    {
        try {
            $resource = AppointmentResource::find($resource_id);

            if (!$resource) {
                return response()->json(['message' => 'Resource not found'], 404);
            }

            return response()->json(
                [
                    'data' => $this->resource_repository->getAvailabilityByResource($resource_id, $request->type_id, $request->date)
                ],
                200
            );

        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
