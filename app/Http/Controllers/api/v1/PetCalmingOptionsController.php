<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetCalmingOptionCollection;
use App\Models\PetCalmingOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetCalmingOptionsController extends Controller
{
    /**
     * List of options to calming a pet
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $options = PetCalmingOption::orderBy('id', 'ASC')->get();

        return (new PetCalmingOptionCollection($options))->response()->setStatusCode(200);
    }
}
