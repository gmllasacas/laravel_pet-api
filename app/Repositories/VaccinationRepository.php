<?php

namespace App\Repositories;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\Helpers;
use App\Exceptions\CouldNotGetMedicationException;
use App\Exceptions\CouldNotGetVaccinationException;
use App\Exceptions\CouldNotGetDataForPDF;
use App\Models\Pet;
use App\Models\PrescriptionItem;
use App\Models\Vaccination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class VaccinationRepository
{
    /**
     * @var Vaccination
     */
    protected $model;

    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * VaccinationRepository constructor.
     *
     * @param Vaccination $item
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(Vaccination $item, EzyVetClient $ezyvet_client)
    {
        $this->model = $item;
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Return specific vaccination from a specific user
     *
     * @param int $user_id
     * @param int $vaccination_id
     *
     * @return mixed
     *
     * @throws CouldNotGetVaccinationException
     */
    public function getSpecific(int $user_id, int $vaccination_id)
    {
        try {
            $query = Vaccination::select('vaccinations.*')
                ->leftJoin('pets as pt', 'pt.ezyvet_animal_id', '=', 'vaccinations.ezyvet_animal_id')
                ->leftJoin('pet_parents as pr', 'pr.pet_id', '=', 'pt.id')
                ->where('vaccinations.id', $vaccination_id)
                ->where('pr.user_id', $user_id);

            return $query->first();
        } catch (\Throwable $e) {
            $message = 'Get Specific Vaccination: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetVaccinationException($message);
        }
    }

    /**
     * Return vaccination list from a specific user for specific pet
     *
     * @param int $user_id
     * @param int $pet_id
     *
     * @return mixed
     *
     * @throws CouldNotGetVaccinationException
     */
    public function listByPet(int $user_id, int $pet_id)
    {
        try {
            $query = Vaccination::select('vaccinations.*')
                ->leftJoin('pets as pt', 'pt.ezyvet_animal_id', '=', 'vaccinations.ezyvet_animal_id')
                ->leftJoin('pet_parents as pr', 'pr.pet_id', '=', 'pt.id')
                ->where('pt.id', $pet_id)
                ->where('pr.user_id', $user_id)
                ->groupBy('vaccinations.id');

            return $query->get();
        } catch (\Throwable $e) {
            $message = 'List Vaccination per Animal: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetVaccinationException($message);
        }
    }

    /**
     * Returns and array with the data for the visit summary pdf
     *
     * Get and organize all the necessary data in order to generate the
     * visit summary pdf to be downloaded.
     *
     *
     * @param Pet $pet
     * @param Vaccination $data
     *
     * @return array
     *
     * @throws CouldNotGetDataForPDF
     */
    public function getVaccinationDataForPdf(Pet $pet, $data): array
    {
        try {
            $vaccinations = collect();

            foreach ($data as $vaccine) {
                $vaccinations->push([
                    'id' => $vaccine->id,
                    'vaccine_id' => $vaccine->product_id,
                    'description' => $vaccine->product ? $vaccine->product->name : null,
                    'code' => $vaccine->product ? $vaccine->product->code : null,
                    'date_of_administration' => $vaccine->date_of_administration ? date("m/d/Y", strtotime($vaccine->date_of_administration)) : null,
                    'date_of_next_administration' => $vaccine->date_of_next_administration ? date("m/d/Y", strtotime($vaccine->date_of_next_administration)) : null,
                    'notes' => $vaccine->notes,
                ]);
            }

            return [
                'pet' => [
                    'id' => $pet->id,
                    'microchip_id' => $pet->microchip_id,
                    'name' => $pet->name,
                    'specie' => $pet->specie->name,
                    'breed' => $pet->breed->name,
                    'sex' => $pet->sex->name,
                    'desexed' => $pet->sex->is_desexed == 1 ? 'Yes' : 'No',
                    'image' => Helpers::getPetImageForPdf($pet),
                    'birthday' => $pet->birthday ? date("m/d/Y", strtotime($pet->birthday)) : null,
                ],
                'vaccinations' => $vaccinations->all(),
            ];
        } catch (\Exception $e) {
            $message = 'Visit Summary PDF: Error getting the visit data, ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetDataForPDF($message);
        }
    }
}
