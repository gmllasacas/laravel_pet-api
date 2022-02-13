<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LocationCollection;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationsController extends Controller
{
    /**
     * Available fields to filter locations
     */
    const AVAILABLE_LOCATION_FILTERS = ['name', 'primary_address', 'secondary_address', 'city', 'state_code', 'zip_code', 'phone_number'];

    /**
     * List of locations
     *
     * List and filter locations. The filters are get form URL params
     * according to AVAILABLE_LOCATION_FILTERS constant. Also there are a
     * q param use to search in all the available files.
     *
     * An query example is
     * URL/api/v1/location?q=TERM&name=NAME&primary_address=ADDRESS&secundary_address=ADDRESS&city=CITY&state_code=XX&zip_code=ZIPCODE&phone_number=NUMBER
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->input();

        $q_filter = $filters['q'] ?? null;
        unset($filters['q']);

        $location_model = Location::orderBy('name', 'asc');

        // Add filter according to parameters
        foreach ($filters as $filter => $term) {

            if ( !in_array($filter, self::AVAILABLE_LOCATION_FILTERS) ) {
                return response()->json(['message' => "$filter is not an available filter"], 400);
            }

            if ( !empty($term) ) {
                $location_model->where($filter, 'LIKE', "%$term%");
            }

        }

        // Add a generic search in all filters if there is q parameter
        if (!empty($q_filter)) {
            $location_model->whereNested(function($query) use ($q_filter) {
                foreach (self::AVAILABLE_LOCATION_FILTERS as $filter) {
                    $query->orWhere($filter, 'LIKE', "%$q_filter%");
                }
            });
        }

        $locations = $location_model->paginate(50)->appends(request()->query());

        return (new LocationCollection($locations))->response()->setStatusCode(200);
    }
}
