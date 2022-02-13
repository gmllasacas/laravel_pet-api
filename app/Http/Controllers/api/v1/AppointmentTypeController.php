<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentTypeCollection;
use App\Models\AppointmentType;
use App\Models\Location;
use App\Repositories\AppointmentResourceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentTypeController extends Controller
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
     * List all visit reasons
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->input();
        $name_filter = $filters['name'] ?? null;

        $type_model = AppointmentType::orderBy('name', 'asc');
        $type_model->where('default_duration', '>' , 5);

        if (!empty($name_filter)) {
            $type_model->where('name', 'LIKE', "%$name_filter%");
        }

        $visit_reasons = $type_model->get();

        return (new AppointmentTypeCollection($visit_reasons))->response()->setStatusCode(200);
    }

    /**
     * Return availability grid
     *
     * @param Request $request
     * @param int $type_id
     *
     * @return JsonResponse
     */
    public function getAvailability(Request $request, int $type_id): JsonResponse
    {
        $validated = $request->validate([
            'date' => 'required|date_format:Y-m-d|after_or_equal:' . date('Y-m-d')
        ]);

        // Currently just one location
        $location = Location::where('active', true)->first();

        return response()->json(
            [
                'data' => $this->resource_repository->getAvailability($location, $type_id, $request->date)
            ],
            200
        );

        return response()->json(['message' => "Getting availability"], 200);
    }
}
