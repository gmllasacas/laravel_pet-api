<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\VaccinationCollection;
use App\Http\Resources\VaccinationResource;
use App\Repositories\VaccinationRepository;
use App\Models\Pet;
use App\Models\Location;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Facades\Config;

class VaccinationController extends Controller
{
    /**
     * @var VaccinationRepository
     */
    protected $vac_repository;

    /**
     * MedicationController constructor.
     *
     * @param VaccinationRepository $vac_repository
     */
    public function __construct(VaccinationRepository $vac_repository)
    {
        $this->vac_repository = $vac_repository;
    }

    /**
     * List of pet vaccinations
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return JsonResponse
     */
    public function index(Request $request, int $pet_id): JsonResponse
    {
        $meds = $this->vac_repository->listByPet($request->user()->id, $pet_id);
        return (new VaccinationCollection($meds))->response()->setStatusCode(200);
    }

    /**
     * Get a specific vaccination
     *
     * @param Request $request
     * @param int $vaccination_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $vaccination_id): JsonResponse
    {
        $med = $this->vac_repository->getSpecific($request->user()->id, $vaccination_id);

        if (!$med) {
            return response()->json(['message' => 'Vaccination not found'], 404);
        }

        return (
            new VaccinationResource($med)
        )->response()->setStatusCode(200);
    }

    /**
     * Generate and download a pdf file for the vaccination records
     *
     * @param Request $request
     * @param int $pet_id
     *
     * @return file
     *
     * @throws \App\Exceptions\CouldNotGetVisitSummaryDataForPDF
     */
    public function downloadVaccinationRecord(Request $request, int $pet_id)
    {
        $pet = $request->user()->pets()->where('id', $pet_id)->first();

        if (!$pet) {
            return response()->json(['message' => 'Pet profile not found'], 404);
        }

        switch ($pet->pet_specie_id) {
            case 1:
            case 2:
                $vaccinations = $this->vac_repository->listByPet($request->user()->id, $pet_id);
                $vaccination_data = $this->vac_repository->getVaccinationDataForPdf($pet, $vaccinations);
                break;
            default:
                return response()->json(['message' => 'Pet specie not yet supported'], 404);
                break;
        }

        // Currently just one location
        $location = Location::where('active', true)->first();
        $vaccination_data['location'] = $location->primary_address . ', ' .
                    $location->name . ', ' .
                    $location->city . ', ' .
                    $location->state . ' ' .
                    $location->zip_code;

        $pdf = PDF::loadView('vaccination.pdf-record', $vaccination_data);

        $pdf->setOptions([
            'dpi' => 300,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        $pdf->setPaper('letter');

        return $pdf->download('pdf_file.pdf');
    }
}
