<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MembershipPlanCollection;
use App\Models\MembershipPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MembershipPlanController extends Controller
{
    /**
     * List of the different Membership Plans
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return (new MembershipPlanCollection(MembershipPlan::get()))->response()->setStatusCode(200);
    }
}
