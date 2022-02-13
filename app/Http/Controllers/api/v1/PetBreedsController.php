<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetBreedCollection;
use App\Models\PetBreed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetBreedsController extends Controller
{
    /**
     * List of pet breeds
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->input();

        $q_filter = $filters['q'] ?? null;
        $specie_id = $filters['specie_id'] ?? null;

        $breeds = PetBreed::orderBy('name', 'asc');

        if ( !empty($specie_id) ) {
            $breeds->where('pet_specie_id', $specie_id);
        }

        if ( !empty($q_filter) ) {
            $breeds->where('name', 'LIKE', "%$q_filter%");
        }

        return (new PetBreedCollection($breeds->get()))->response()->setStatusCode(200);
    }
}
