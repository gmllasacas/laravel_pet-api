<?php


namespace App\Repositories;


use App\Classes\EzyVet\EzyVetClient;
use App\Exceptions\CouldNotGetMedicationException;
use App\Models\Pet;
use App\Models\PrescriptionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;

class MedicationRepository
{
    /**
     * @var PrescriptionItem
     */
    protected $model;

    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * MedicationRepository constructor.
     *
     * @param PrescriptionItem $item
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(PrescriptionItem $item, EzyVetClient $ezyvet_client)
    {
        $this->model = $item;
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Set a new Prescription Item model into the model attribute
     *
     * @param PrescriptionItem $item
     *
     * @return void
     */
    public function setModel(PrescriptionItem $item): void
    {
        $this->model = $item;
    }

    /**
     * Return specific medication from a specific user
     *
     * @param int $user_id
     * @param int $med_id
     *
     * @return mixed
     *
     * @throws CouldNotGetMedicationException
     */
    public function getSpecific(int $user_id, int $med_id)
    {
        try {
            $query = PrescriptionItem::select('prescription_items.*')
                ->leftJoin('prescriptions as p', 'p.id', '=', 'prescription_items.prescription_id')
                ->leftJoin('pets as pt', 'pt.ezyvet_animal_id', '=', 'p.ezyvet_animal_id')
                ->leftJoin('pet_parents as pr', 'pr.pet_id', '=', 'pt.id')
                ->where('prescription_items.id', $med_id)
                ->where('pr.user_id', $user_id);

            return $query->first();
        } catch (\Throwable $e) {
            $message = 'Get Specific Medication: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetMedicationException($message);
        }
    }

    /**
     * Return medication list from a specific user for specific pet
     *
     * @param int $user_id
     * @param int $pet_id
     *
     * @return mixed
     *
     * @throws CouldNotGetMedicationException
     */
    public function listByPet(int $user_id, int $pet_id)
    {
        try {
            $query = PrescriptionItem::select('prescription_items.*')
                ->leftJoin('prescriptions as p', 'p.id', '=', 'prescription_items.prescription_id')
                ->leftJoin('pets as pt', 'pt.ezyvet_animal_id', '=', 'p.ezyvet_animal_id')
                ->leftJoin('pet_parents as pr', 'pr.pet_id', '=', 'pt.id')
                ->where('pt.id', $pet_id)
                ->where('pr.user_id', $user_id)
                ->groupBy('prescription_items.id');

            return $query->get();
        } catch (\Throwable $e) {
            $message = 'List Medication per Animal: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetMedicationException($message);
        }
    }

    /**
     * Request Ezyvet communication
     *
     * @return void
     *
     * @throws CouldNotCreateANewAppointmentException
     */
    public function requestCommunication(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $user = Auth::user();

            $data = [];
            $data['associated_type'] = 'Animal';
            $data['associated_id'] = $this->model->prescription->ezyvet_animal_id;
            $data['contact_detail_type_id'] = 1;
            $data['destination'] = $user->email;
            $data['direction'] = 'Incoming';
            $data['content_format'] = 'PlainText';
            $data['status'] = 'Pending';
            $data['communicating_type'] = 'Animal';
            $data['communicating_id'] = $this->model->prescription->ezyvet_animal_id;
            $data['user_resource'] = 1;

            $content = "{$user->first_name} {$user->last_name}
            Email: {$user->email}
            Phone: {$user->phone_number}
            Pet name: {$this->model->prescription->pet->name}, id: {$this->model->prescription->ezyvet_animal_id}
            Medication:
            {$this->model->product->name}, id: {$this->model->product->ezyvet_product_id}, code: {$this->model->product->code}
            Qty: {$this->model->qty}, Remaining: {$this->model->remaining}
            Instruction: {$this->model->instructions}
            Date Start: {$this->model->date_start}";
            $data['content'] = $content;

            $communication = $this->ezyvet_client->createCommunication($data);

            $this->model->requested = 1;
            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Request communication: created successfully, ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Request communication: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewAppointmentException($message);

        } catch (EzyVetClientCouldNotCreateANewAppointmentException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Request communication: Error creating a new EzyVet Communication, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewAppointmentException($message);

        }
    }
}
