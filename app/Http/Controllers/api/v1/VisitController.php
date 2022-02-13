<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetProfileResource;
use App\Http\Resources\VisitCollection;
use App\Http\Resources\VisitSummaryResource;
use App\Models\Consult;
use App\Models\Pet;
use App\Repositories\VisitRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use PDF;

class VisitController extends Controller
{
    /**
     * List the visit history for a pet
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

        return (new VisitCollection($pet->visits))->response()->setStatusCode(200);
    }

    /**
     * Returns visitgit status summary
     *
     * @param Request $request
     * @param int $pet_id
     * @param int $consult_id
     *
     * @return JsonResponse
     */
    public function get(Request $request, int $pet_id, int $consult_id): JsonResponse
    {
        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        $visit = Consult::where('id', $consult_id)
            ->where('ezyvet_animal_id', $pet->ezyvet_animal_id)
            ->first();

        if (!$visit) {
            return response()->json(['message' => 'Visit not found'], 404);
        }

        return (new VisitSummaryResource($visit))->response()->setStatusCode(200);
    }

    /**
     * Generate and download a pdf file
     *
     * @param Request $request
     * @param int $pet_id
     * @param int $consult_id
     *
     * @return JsonResponse
     *
     * @throws \App\Exceptions\CouldNotGetVisitSummaryDataForPDF
     */
    public function download(Request $request, int $pet_id, int $consult_id)
    {
        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        $visit = Consult::where('id', $consult_id)
            ->where('ezyvet_animal_id', $pet->ezyvet_animal_id)
            ->first();

        if (!$visit) {
            return response()->json(['message' => 'Visit not found'], 404);
        }

        $repository = new VisitRepository($visit);

        $pdf = PDF::loadView('visit.pdf-summary', $repository->getVisitDataForPdf());
        $pdf->setOptions([
            'dpi' => 300,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        $pdf->setPaper('letter');

        return $pdf->download('pdf_file.pdf');
    }
}
