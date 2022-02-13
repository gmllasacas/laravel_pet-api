<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetSexCollection;
use App\Models\PetSex;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetSexesController extends Controller
{
    /**
     * List of pet sexes
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $sexes = PetSex::orderBy('id', 'asc')->get();

        return (new PetSexCollection($sexes))->response()->setStatusCode(200);
    }
}
