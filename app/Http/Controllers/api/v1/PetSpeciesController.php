<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetSpecieCollection;
use App\Models\PetSpecie;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetSpeciesController extends Controller
{
    /**
     * List all pet species
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->input();

        $q_filter = $filters['q'] ?? null;

        $species = PetSpecie::orderBy('id', 'asc');

        if ( !empty($q_filter) ) {
            $species->where('name', 'LIKE', "%$q_filter%");
        }

        return (new PetSpecieCollection($species->get()))->response()->setStatusCode(200);
    }
}
