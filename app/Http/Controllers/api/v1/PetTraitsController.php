<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetTraitsCollection;
use App\Models\PetTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetTraitsController extends Controller
{
    /**
     * List pet traits
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $traits = PetTrait::orderBy('id', 'asc')->get();

        return (new PetTraitsCollection($traits))->response()->setStatusCode(200);
    }
}
