<?php


namespace App\Classes;


use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Events\InvoiceApproved;
use App\Models\Appointment;
use App\Models\AppointmentResource;
use App\Models\AppointmentStatus;
use App\Models\AppointmentType;
use App\Models\Consult;
use App\Models\ContactDetailsType;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Payment;
use App\Models\PaymentInvoice;
use App\Models\PaymentMethod;
use App\Models\Pet;
use App\Models\PetBreed;
use App\Models\PetProblem;
use App\Models\PetSex;
use App\Models\PetSpecie;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Species;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\Veterinarian;
use App\Repositories\AppointmentRepository;
use App\Repositories\NotificationRepository;
use Illuminate\Support\Facades\DB;

class DataPullerEzyvet
{
    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * DataPullerEzyvet constructor.
     *
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(EzyVetClient $ezyvet_client)
    {
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Pull pet species list from EzyVet
     *
     * It is populating the table pet_species
     *
     * @return void
     */
    public function pullPetSpecies(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $species_page_total = 1;

            DB::table('pet_species')->truncate();

            for ($i = 1; $i <= $species_page_total; $i++) {
                $ezyvet_species = $this->ezyvet_client->getPetSpecies($i);
                $species_page_total = $ezyvet_species['meta']['items_page_total'];

                $list = $ezyvet_species['items'];

                echo "Species page $i pulled.\r\n";

                $species_pulled = array_map(function ($specie) {
                    $specie_to_save = [
                        'id' => $specie['species']['id'],
                        'name' => $specie['species']['name']
                    ];

                    PetSpecie::updateOrCreate(['id' => $specie_to_save['id']], $specie_to_save);

                    echo "Specie " . $specie_to_save['name'] . " saved.\r\n";

                    return $specie_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull pet breeds list from EzyVet
     *
     * It is populating the table pet_breeds
     *
     * @return void
     */
    public function pullPetBreeds(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $breeds_page_total = 1;

            DB::table('pet_breeds')->truncate();

            for ($i = 1; $i <= $breeds_page_total; $i++) {
                $ezyvet_breeds = $this->ezyvet_client->getPetBreeds($i);

                $breeds_page_total = $ezyvet_breeds['meta']['items_page_total'];

                $list = $ezyvet_breeds['items'];

                echo "Breeds page $i pulled.\r\n";

                $breeds_pulled = array_map(function ($breed) {
                    $breed_to_save = [
                        'id' => $breed['breed']['id'],
                        'pet_specie_id' => $breed['breed']['species_id'],
                        'name' => $breed['breed']['name']
                    ];

                    PetBreed::updateOrCreate(['id' => $breed_to_save['id']], $breed_to_save);

                    echo "Breed " . $breed_to_save['name'] . " saved.\r\n";

                    return $breed_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull pet sex list from EzyVet
     *
     * It is populating the table pet_sexes
     *
     * @return void
     */
    public function pullPetSexList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            DB::table('pet_sexes')->truncate();

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_sex_list = $this->ezyvet_client->getPetSexList($i);
                $list_page_total = $ezyvet_sex_list['meta']['items_page_total'];

                $list = $ezyvet_sex_list['items'];

                echo "Pet sex list page $i pulled.\r\n";

                $list_pulled = array_map(function ($sex) {
                    $sex_to_save = [
                        'id' => $sex['sex']['id'],
                        'name' => $sex['sex']['name'],
                        'abbreviation' => $sex['sex']['abbreviation'],
                        'is_desexed' => $sex['sex']['is_desexed'] ?: 0
                    ];

                    PetSex::updateOrCreate(['id' => $sex_to_save['id']], $sex_to_save);

                    echo "Pet sex " . $sex_to_save['name'] . " saved.\r\n";

                    return $sex_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull pet problems list from EzyVet
     *
     * It is populating the table ***
     *
     * @return void
     */
    public function pullPetProblemsList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            DB::table('pet_problems')->truncate();

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_sex_list = $this->ezyvet_client->getPetProblems($i);
                $list_page_total = $ezyvet_sex_list['meta']['items_page_total'];

                $list = $ezyvet_sex_list['items'];

                echo "Pet problems list page $i pulled.\r\n";

                $list_pulled = array_map(function ($problem) {
                    $problem_to_save = [
                        'id' => $problem['presentingproblem']['id'],
                        'name' => $problem['presentingproblem']['name'],
                    ];

                    PetProblem::updateOrCreate(['id' => $problem_to_save['id']], $problem_to_save);

                    echo "Pet problem item " . $problem_to_save['name'] . " saved.\r\n";

                    return $problem_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull pet problems list from EzyVet
     *
     * It is populating the table ***
     *
     * @return void
     */
    public function pullVeterinariansList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            DB::table('veterinarians')->truncate();

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_sex_list = $this->ezyvet_client->getVeterinarians($i);
                $list_page_total = $ezyvet_sex_list['meta']['items_page_total'];

                $list = $ezyvet_sex_list['items'];

                echo "Veterinarians list page $i pulled.\r\n";

                $list_pulled = array_map(function ($vet) {
                    $resource = AppointmentResource::where('name', $vet['user']['name'])->
                        where('access', 'On Calendar')->first();

                    if ($resource) {
                        $resource_id = $resource ? $resource->id : null;

                        $vet_to_save = [
                            'id' => $vet['user']['id'],
                            'resource_id' => $resource_id,
                            'name' => $vet['user']['name'],
                            'code' => $vet['user']['code'],
                        ];

                        Veterinarian::updateOrCreate(['id' => $vet_to_save['id']], $vet_to_save);

                        echo "Vet " . $vet_to_save['name'] . " saved.\r\n";

                        return $vet_to_save;
                    }

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull appointments data from EzyVet
     *
     * It is updating the appointments in app DB
     *
     * @param string $field
     *
     * @return void
     */
    public function pullAppointments(string $field): void
    {
        switch ($field) {

            case 'all':
                $this->pullAppointmentsByFilter([]);

                break;

            case 'appointment_type':
                $types = AppointmentType::where('active', 1)->get();

                foreach ($types as $type) {
                    $this->pullAppointmentsByFilter(['type_id' => $type['id']]);
                }

            case 'sales_resource':
                $vets = Veterinarian::select('resource_id')
                    ->where('active', true)
                    ->distinct()
                    ->get();

                foreach ($vets as $vet) {
                    $this->pullAppointmentsByFilter(['sales_resource' => $vet['resource_id']]);
                }

                break;

            case 'contact_id':
                $contacts = Appointment::select('ezyvet_contact_id')
                    ->where('cancel', false)
                    ->whereNotNull('ezyvet_contact_id')
                    ->whereNull('ezyvet_consult_id')
                    ->distinct()
                    ->get();

                foreach ($contacts as $contact) {
                    $this->pullAppointmentsByFilter(['contact_id' => $contact['ezyvet_contact_id']]);
                }

                break;
        }
    }

    /**
     * Pull appointments filtering by specific fields from EzyVet
     *
     * It is updating the appointments in app DB
     *
     * @return void
     */
    public function pullAppointmentsByFilter($filter): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_appointment_type_list = $this->ezyvet_client->getAppointments($filter, $i);
                $list_page_total = $ezyvet_appointment_type_list['meta']['items_page_total'];

                $list = $ezyvet_appointment_type_list['items'];

                echo "Appointments for " . json_encode($filter) . " page $i pulled.\r\n";

                $list_pulled = array_map(function ($appointment) {
                    $data_to_update = [
                        'resource_id'               => $appointment['appointment']['sales_resource'],
                        'status_id'                 => $appointment['appointment']['status_id'],
                        'description'               => $appointment['appointment']['description'],
                        'cancel'                    => $appointment['appointment']['active'] ? 0 : 1,
                        'cancellation_reason'       => $appointment['appointment']['cancellation_reason'],
                        'cancellation_reason_text'  => $appointment['appointment']['cancellation_reason_text'],
                    ];

                    if (!empty($appointment['appointment']['consult_id'])) {
                        $data_to_update['ezyvet_consult_id'] = $appointment['appointment']['consult_id'];
                    }

                    $appointment_updated = Appointment::where('ezyvet_appointment_id', $appointment['appointment']['id'])->update($data_to_update);

                    if (!$appointment_updated) {
                        $user = User::where('ezyvet_contact_id', $appointment['appointment']['contact_id'])->first();
                        $pet = Pet::where('ezyvet_animal_id', $appointment['appointment']['animal_id'])->first();

                        $data_to_update['user_id'] = $user ? $user->id : 0;
                        $data_to_update['pet_id'] = $pet ? $pet->id : 0;
                        $data_to_update['location_id'] = 1;
                        $data_to_update['type_id'] = $appointment['appointment']['type_id'];
                        $data_to_update['start_at'] = $appointment['appointment']['start_at'];
                        $data_to_update['duration'] = $appointment['appointment']['duration'];
                        $data_to_update['ezyvet_appointment_id'] = $appointment['appointment']['id'];
                        $data_to_update['ezyvet_animal_id'] = $appointment['appointment']['animal_id'];
                        $data_to_update['ezyvet_event_group'] = $appointment['appointment']['event_group'];
                        $item = Appointment::create($data_to_update);

                        if ($item->status && $item->status->name == 'Confirmed' && $item->user) {
                            $text = "Hi there! 👋 Your vet appointment is officially booked.";
                            $link = config('frontend.web.url') . '/appointments';
                            if ($item->user->notification_settings && $item->user->notification_settings->appointments_sms) {
                                Helpers::sendSMS($item->user, $text.' '.$link);
                            }
                            if ($item->user->notification_settings && $item->user->notification_settings->appointments_push_notification) {
                                NotificationRepository::addNotification($item->user->id, $text, 'Appointment Confirmed', 'Appointment', $link);
                            }

                            $app_repo = new AppointmentRepository($item, new EzyVetClient(new EzyVetToken()));
                            $app_repo->setAppointment($item);
                            $app_repo->confirmationMail();
                        }

                        echo "Appointment " . $appointment['appointment']['id'] .
                            " for contact " . $appointment['appointment']['contact_id'] .
                            " didn't exist in app DB.\r\n";
                    } else {
                        echo "Appointment " . $appointment['appointment']['id'] .
                            " for contact " . $appointment['appointment']['contact_id'] .
                            " saved.\r\n";
                    }

                    return $data_to_update;

                }, $list);
            }

            DB::statement("
                UPDATE appointments A
                INNER JOIN pets P
                ON A.ezyvet_animal_id = P.ezyvet_animal_id
                AND A.pet_id = 0
                SET A.pet_id = P.id
            ");

            DB::statement("
                UPDATE appointments A
                INNER JOIN users U
                ON A.ezyvet_contact_id = U.ezyvet_contact_id
                AND A.user_id = 0
                SET A.user_id = U.id
            ");

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull appointment types list from EzyVet
     *
     * It is populating the table appointment_types
     *
     * @return void
     */
    public function pullAppointmentTypeList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            DB::table('appointment_types')->truncate();

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_appointment_type_list = $this->ezyvet_client->getAppointmentTypeList($i);
                $list_page_total = $ezyvet_appointment_type_list['meta']['items_page_total'];

                $list = $ezyvet_appointment_type_list['items'];

                echo "Appointment type list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $type_to_save = [
                        'id' => $type['appointmenttype']['id'],
                        'name' => $type['appointmenttype']['name'],
                        'default_duration' => $type['appointmenttype']['default_duration'],
                        'active' => true
                    ];

                    AppointmentType::updateOrCreate(['id' => $type_to_save['id']], $type_to_save);

                    echo "Appointment type " . $type_to_save['name'] . " saved.\r\n";

                    return $type_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull appointment status list from EzyVet
     *
     * It is populating the table appointment_statuses
     *
     * @return void
     */
    public function pullAppointmentStatusList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            DB::table('appointment_statuses')->truncate();

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_appointment_status_list = $this->ezyvet_client->getAppointmentStatusList($i);
                $list_page_total = $ezyvet_appointment_status_list['meta']['items_page_total'];

                $list = $ezyvet_appointment_status_list['items'];

                echo "Appointment status list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $status_to_save = [
                        'id' => $type['appointmentstatus']['id'],
                        'name' => $type['appointmentstatus']['name'],
                        'active' => true
                    ];

                    AppointmentStatus::updateOrCreate(['id' => $status_to_save['id']], $status_to_save);

                    echo "Appointment status " . $status_to_save['name'] . " saved.\r\n";

                    return $status_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull appointment resources list from EzyVet
     *
     * It is populating the table appointment_resources
     *
     * @return void
     */
    public function pullAppointmentResourcesList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_appointment_status_list = $this->ezyvet_client->getAppointmentResourcesList($i);
                $list_page_total = $ezyvet_appointment_status_list['meta']['items_page_total'];

                $list = $ezyvet_appointment_status_list['items'];

                echo "Appointment resources list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $resource_to_save = [
                        'id' => $type['resource']['id'],
                        'name' => $type['resource']['name'],
                        'type' => $type['resource']['type'],
                        'access' => $type['resource']['access'],
                        'ownership_id' => $type['resource']['ownership_id'],
                        'active' => true
                    ];

                    AppointmentResource::updateOrCreate(['id' => $resource_to_save['id']], $resource_to_save);

                    echo "Appointment resource " . $resource_to_save['name'] . " saved.\r\n";

                    return $resource_to_save;

                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull prescriptions list from EzyVet
     *
     * It is populating the tables prescriptions and prescription_items
     *
     * @return void
     */
    public function pullPrescriptionsList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;
            $list = [];

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getPrescriptionsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = array_merge($list, $ezyvet_list['items']);

                echo "Prescriptions list page $i pulled.\r\n";
            }

            $list_pulled = array_map(function ($type) {
                $resource_to_save = [
                    'ezyvet_prescription_id' => $type['prescription']['id'],
                    'ezyvet_animal_id' => $type['prescription']['animal_id'],
                    'ezyvet_consult_id' => $type['prescription']['consult_id'] ? $type['prescription']['consult_id'] : null,
                    'ezyvet_prescribing_vet_user_id' => $type['prescription']['prescribing_vet_user_id'],
                    'date_of_prescription' => date('Y-m-d', $type['prescription']['date_of_prescription']),
                    'active' => $type['prescription']['active']
                ];

                Prescription::updateOrCreate(['ezyvet_prescription_id' => $resource_to_save['ezyvet_prescription_id']], $resource_to_save);

                echo "Prescription " . $resource_to_save['ezyvet_prescription_id'] . " saved.\r\n";

                return $resource_to_save;
            }, $list);

            $list_page_total = 1;
            $list = [];

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getPrescriptionItemsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = array_merge($list, $ezyvet_list['items']);

                echo "Prescription items list page $i pulled.\r\n";
            }

            DB::table('prescription_items')->truncate();

            $list_pulled = array_map(function ($type) {
                if ($type['prescriptionitem']['prescription_id']) {
                    $prescription = Prescription::query()
                        ->where('ezyvet_prescription_id', $type['prescriptionitem']['prescription_id'])->first();

                    $product = Product::query()
                        ->where('ezyvet_product_id', $type['prescriptionitem']['product_id'])->first();
                    $resource_to_save = [
                        'prescription_id' => $prescription ? $prescription->id : null,
                        'product_id' => $product ? $product->id : null,
                        'qty' => $type['prescriptionitem']['qty'],
                        'remaining' => $type['prescriptionitem']['remaining'],
                        'instructions' => $type['prescriptionitem']['instructions'],
                        'date_start' => date('Y-m-d', $type['prescriptionitem']['date_start']),
                    ];

                    PrescriptionItem::create($resource_to_save);

                    echo "Prescription Item " . $resource_to_save['prescription_id'] . " saved.\r\n";

                    return $resource_to_save;
                }
            }, $list);

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull products list from EzyVet
     *
     * It is populating the table products
     *
     * @return void
     */
    public function pullProductsList(): void
    {
        try {
            $list_page_total = 1;
            $list = [];

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getProductGroupsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = array_merge($list, $ezyvet_list['items']);

                echo "Product group list page $i pulled.\r\n";
            }

            $list_pulled = array_map(function ($type) {
                $resource_to_save = [
                    'active' => $type['productgroup']['active'],
                    'ezyvet_group_id' => $type['productgroup']['id'],
                    'name' => $type['productgroup']['name'],
                    'description' => $type['productgroup']['description'],
                ];

                ProductGroup::updateOrCreate(['ezyvet_group_id' => $resource_to_save['ezyvet_group_id']], $resource_to_save);

                echo "Product group " . $resource_to_save['name'] . " saved.\r\n";

                return $resource_to_save;
            }, $list);

            //pull products after product groups
            //DB::table('products')->truncate();

            $list_page_total = 1;
            $list = [];

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getProductsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Product list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $group = ProductGroup::query()->where('ezyvet_group_id', $type['product']['product_group_id'])->first();

                    $resource_to_save = [
                        'active' => $type['product']['active'],
                        'ezyvet_product_id' => $type['product']['id'],
                        'name' => $type['product']['name'],
                        'code' => $type['product']['code'],
                        'product_group_id' => $group ? $group->id : null,
                        'description' => $type['product']['description'],
                        'warning' => $type['product']['warning'],
                        'is_sold' => $type['product']['is_sold'],
                        'is_purchased' => $type['product']['is_purchased'],
                        'is_container' => $type['product']['is_container'],
                        'product_identifier' => $type['product']['product_identifier'],
                        'product_schedule_or_class' => $type['product']['product_schedule_or_class'],
                        'is_derived_price' => $type['product']['is_derived_price'],
                        'type' => $type['product']['type'],
                    ];

                    Product::updateOrCreate(['ezyvet_product_id' => $resource_to_save['ezyvet_product_id']], $resource_to_save);

                    echo "Product " . $resource_to_save['name'] . " saved.\r\n";

                    return $resource_to_save;
                }, $list);
            }

        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Pull consults list from EzyVet
     *
     * It is populating the table consults
     *
     * @return void
     */
    public function pullConsultsList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getConsultsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Consult list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $resource_to_save = [
                        'active' => $type['consult']['active'],
                        'ezyvet_consult_id' => $type['consult']['id'],
                        'ezyvet_ownership_id' => $type['consult']['ownership_id'],
                        'ezyvet_animal_id' => $type['consult']['animal_id'],
                        'ezyvet_vet_id' => $type['consult']['vet_id'],
                        'code' => $type['consult']['code'],
                        'date' => $type['consult']['date'] ? date('Y-m-d', $type['consult']['date']) : null,
                        'description' => $type['consult']['description'],
                        'ezyvet_referring_vet_contact_id' => $type['consult']['referring_vet_contact_id'] ? $type['consult']['referring_vet_contact_id'] : null,
                        'ezyvet_referring_clinic_id' => $type['consult']['referring_clinic_id'] ? $type['consult']['referring_clinic_id'] : null,
                        'ezyvet_presenting_problem_link_list' => $type['consult']['presenting_problem_link_list'],
                    ];

                    Consult::updateOrCreate(['ezyvet_consult_id' => $resource_to_save['ezyvet_consult_id']], $resource_to_save);

                    echo "Consult " . $resource_to_save['code'] . " saved.\r\n";

                    return $resource_to_save;
                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull vaccination list from EzyVet
     *
     * It is populating the table vaccinations
     *
     * @return void
     */
    public function pullVaccinationsList(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getVaccinationsList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Vaccination list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $product = Product::query()
                        ->where('ezyvet_product_id', $type['vaccination']['product_id'])->first();

                    $consult = Consult::query()
                        ->where('ezyvet_consult_id', $type['vaccination']['consult_id'])->first();

                    $resource_to_save = [
                        'active' => $type['vaccination']['active'],
                        'ezyvet_vaccination_id' => $type['vaccination']['id'],
                        'ezyvet_vet_id' => $type['vaccination']['vet_id'],
                        'ezyvet_consult_id' => $type['vaccination']['consult_id'] ? $type['vaccination']['consult_id'] : null,
                        'product_id' => $product ? $product->id : null,
                        'ezyvet_animal_id' => $consult ? $consult->ezyvet_animal_id : null,
                        'qty' => $type['vaccination']['qty'],
                        'description' => $type['vaccination']['description'],
                        'notes' => $type['vaccination']['notes'],
                        'date_of_administration' => $type['vaccination']['date_of_administration'] ?
                            date('Y-m-d', $type['vaccination']['date_of_administration']) : null,
                        'date_of_next_administration' => $type['vaccination']['date_of_next_administration'] ?
                            date('Y-m-d', $type['vaccination']['date_of_next_administration']) : null,
                    ];

                    Vaccination::updateOrCreate(['ezyvet_vaccination_id' => $resource_to_save['ezyvet_vaccination_id']], $resource_to_save);

                    echo "Vaccination " . $resource_to_save['ezyvet_vaccination_id'] . " saved.\r\n";

                    return $resource_to_save;
                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull contact details types list from EzyVet
     *
     * It is populating the table contact_details_types
     *
     * @return void
     */
    public function pullContactDetailsTypes(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            //pull contact details types
            DB::table('contact_details_types')->truncate();

            $list_page_total = 1;
            $list = [];

            for ($i = 1; $i <= $list_page_total; $i++) {
                $ezyvet_list = $this->ezyvet_client->getContactDetailsTypeList($i);
                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Contact details type list page $i pulled.\r\n";

                $list_pulled = array_map(function ($type) {
                    $resource_to_save = [
                        'active' => $type['contactdetailtype']['active'],
                        'ezyvet_contact_type_id' => $type['contactdetailtype']['id'],
                        'name' => $type['contactdetailtype']['name'],
                    ];

                    ContactDetailsType::updateOrCreate(['ezyvet_contact_type_id' => $resource_to_save['ezyvet_contact_type_id']], $resource_to_save);

                    echo "Contact details type " . $resource_to_save['name'] . " saved.\r\n";

                    return $resource_to_save;
                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

    /**
     * Pull payments from EzyVet
     *
     * Store payments in the app DB, if the payment doesn't exist yet.
     * Also, it store the invoices IDs linked to the specific payment.
     *
     * @return void
     */
    public function pullPayments(): void
    {
        try {
            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {

                $ezyvet_list = $this->ezyvet_client->getPayments($i);

                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Payments page $i pulled.\r\n";

                $list_pulled = array_map(function ($payment) {
                    $resource_to_save = [];

                    $old_payment = Payment::where('id', $payment['payment']['id'])
                        ->where('ezyvet_contact_id', $payment['payment']['client_id'])
                        ->first();

                    if (!$old_payment) {
                        $resource_to_save = [
                            'id' => $payment['payment']['id'],
                            'ezyvet_contact_id' => $payment['payment']['client_id'],
                            'details' => $payment['payment']['details'],
                            'amount' => $payment['payment']['amount'],
                            'date' => $payment['payment']['date'],
                            'available' => $payment['payment']['available'],
                            'allocated' => $payment['payment']['allocated'],
                            'cash_amount' => $payment['payment']['cash_amount'],
                            'cash_change' => $payment['payment']['cash_change'],
                            'rounding_factor' => $payment['payment']['rounding_factor'],
                            'comments' => substr($payment['payment']['comments'], 0, 250),
                            'method' => $payment['payment']['method'],
                            'ownership_id' => $payment['payment']['ownership_id'],
                            'status' => $payment['payment']['status'],
                            'active' => $payment['payment']['active'],
                            'ezy_vet_created_at' => $payment['payment']['created_at'],
                            'ezy_vet_modified_at' => $payment['payment']['modified_at'],
                        ];

                        $new_payment = Payment::create($resource_to_save);

                        echo "Payment " . $resource_to_save['id'] . " saved.\r\n";
                    }

                    foreach ($payment['payment']['linked_invoices'] as $invoice) {
                        PaymentInvoice::firstOrCreate([
                            'payment_id' => $payment['payment']['id'],
                            'invoice_id' => $invoice['id'],
                            'allocated_amount' => $invoice['allocated_amount']
                        ]);
                    }

                    if (!empty($resource_to_save)) {
                        return $resource_to_save;
                    }

                }, $list);
            }

        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Pull invoices from EzyVet
     *
     * It stores the invoice in the table invoices if that specific
     * invoice already exist and the modified_at is higher the invoice is updated
     *
     * @return void
     */
    public function pullInvoices(): void
    {
        try {
            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {

                $ezyvet_list = $this->ezyvet_client->getInvoice($i);

                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Invoices list page $i pulled.\r\n";

                $list_pulled = array_map(function ($invoice) {
                    $user = User::where('ezyvet_contact_id', intval($invoice['invoice']['contact_id']))->first();

                    if ($user) {
                        $old_invoice = Invoice::where('id', $invoice['invoice']['id'])
                            ->where('ezyvet_contact_id', intval($invoice['invoice']['contact_id']))
                            ->first();

                        if (!$old_invoice) {
                            $resource_to_save = [
                                'id' => $invoice['invoice']['id'],
                                'ezyvet_contact_id' => intval($invoice['invoice']['contact_id']),
                                'ezyvet_consult_id' => intval($invoice['invoice']['consult_id']),
                                'ezyvet_animal_id' => intval($invoice['invoice']['animal_id']),
                                'code' => $invoice['invoice']['code'],
                                'subtotal' => $invoice['invoice']['subtotal'],
                                'tax' => $invoice['invoice']['tax'],
                                'includes_tax' => $invoice['invoice']['includes_tax'],
                                'payment_terms_id' => intval($invoice['invoice']['payment_terms_id'] ?? 0),
                                'date' => $invoice['invoice']['date'],
                                'date_due' => $invoice['invoice']['date_due'],
                                'date_approved' => $invoice['invoice']['date_approved'],
                                'approved_by' => intval($invoice['invoice']['approved_by'] ?? 0),
                                'customer_reference_number' => $invoice['invoice']['customer_reference_number'],
                                'ownership_id' => intval($invoice['invoice']['ownership_id'] ?? 0),
                                'active' => $invoice['invoice']['active'],
                                'ezy_vet_created_at' => $invoice['invoice']['created_at'],
                                'ezy_vet_modified_at' => $invoice['invoice']['modified_at']
                            ];

                            $new_invoice = Invoice::create($resource_to_save);

                            if ($invoice['invoice']['approved_by']) {
                                event(new InvoiceApproved($new_invoice));
                            }

                            echo "Invoice " . $resource_to_save['id'] . " for contact_id " . intval($invoice['invoice']['contact_id']) . " saved.\r\n";

                            return $resource_to_save;

                        } elseif ($invoice['invoice']['modified_at'] > $old_invoice->ezy_vet_modified_at) {
                            $old_approved_by = $old_invoice->approved_by;

                            $old_invoice->ezyvet_contact_id = $invoice['invoice']['contact_id'];
                            $old_invoice->ezyvet_consult_id = $invoice['invoice']['consult_id'] ?: $old_invoice->ezyvet_consult_id;
                            $old_invoice->ezyvet_animal_id = $invoice['invoice']['animal_id'];
                            $old_invoice->code = $invoice['invoice']['code'];
                            $old_invoice->subtotal = $invoice['invoice']['subtotal'];
                            $old_invoice->tax = $invoice['invoice']['tax'];
                            $old_invoice->includes_tax = $invoice['invoice']['includes_tax'];
                            $old_invoice->payment_terms_id = $invoice['invoice']['payment_terms_id'];
                            $old_invoice->date = $invoice['invoice']['date'];
                            $old_invoice->date_due = $invoice['invoice']['date_due'];
                            $old_invoice->date_approved = $invoice['invoice']['date_approved'];
                            $old_invoice->approved_by = intval($invoice['invoice']['approved_by'] ?? 0);
                            $old_invoice->customer_reference_number = $invoice['invoice']['customer_reference_number'];
                            $old_invoice->ownership_id = $invoice['invoice']['ownership_id'];
                            $old_invoice->active = $invoice['invoice']['active'];
                            $old_invoice->ezy_vet_created_at = $invoice['invoice']['created_at'];
                            $old_invoice->ezy_vet_modified_at = $invoice['invoice']['modified_at'];

                            $old_invoice->save();

                            if ($old_approved_by != $invoice['invoice']['approved_by']) {
                                event(new InvoiceApproved($old_invoice));
                                InvoiceLine::where('invoice_id', $old_invoice->id)->delete();
                            }

                            echo "Invoice " . $old_invoice->id . " for contact_id " . $invoice['invoice']['contact_id'] . " updated.\r\n";

                            return $old_invoice->toArray();
                        }
                    }

                }, $list);
            }

        } catch (\Throwable $e) {
            echo $e->getMessage() . "\r\n";
        }
    }

    /**
     * Pull invoice lines from EzyVet
     *
     * Pull invoice lines from invoices already store in the app DB.
     * Store the invoice lines in the table invoice_lines
     *
     * @return void
     */
    public function pullInvoiceLines(): void
    {
        $invoices = DB::select( DB::raw("
            SELECT I.id
            FROM invoices AS I
            LEFT JOIN invoice_lines AS IL
            ON IL.invoice_id = I.id
            WHERE IL.invoice_id IS NULL
            AND I.updated_at > '" . date("Y-m-d H:i:s", strtotime("-2 days")) . "'
        "));

        $invoices = json_decode(json_encode($invoices),true);

        foreach ($invoices as $invoice) {
            $this->pullInvoiceLinesByInvoice($invoice['id']);
        }
    }

    /**
     * Pull and store invoice lines by invoice_id
     *
     * @param int $invoice_id
     *
     * @return void
     */
    public function pullInvoiceLinesByInvoice(int $invoice_id): void
    {
        try {
            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {

                $ezyvet_list = $this->ezyvet_client->getInvoiceLineByInvoice($invoice_id, $i);

                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Invoices list page $i pulled.\r\n";

                $list_pulled = array_map(function ($invoice_line) use ($invoice_id) {
                    $old_line = InvoiceLine::where('id', $invoice_line['invoiceline']['id'])
                        ->where('ezyvet_animal_id', $invoice_line['invoiceline']['animal_id'])
                        ->first();

                    if (!$old_line) {
                        $resource_to_save = [
                            'id' => $invoice_line['invoiceline']['id'],
                            'invoice_id' => $invoice_line['invoiceline']['invoice_id'],
                            'product_id' => $invoice_line['invoiceline']['product_id'],
                            'ezyvet_consult_id' => $invoice_line['invoiceline']['consult_id'],
                            'ezyvet_animal_id' => $invoice_line['invoiceline']['animal_id'],
                            'location_id' => $invoice_line['invoiceline']['location_id'],
                            'staff_user_id' => $invoice_line['invoiceline']['staff_user_id'],
                            'name' => $invoice_line['invoiceline']['name'],
                            'quantity' => $invoice_line['invoiceline']['quantity'],
                            'discount' => $invoice_line['invoiceline']['discount'],
                            'price' => $invoice_line['invoiceline']['price'],
                            'price_tax' => $invoice_line['invoiceline']['price_tax'],
                            'standard_price' => $invoice_line['invoiceline']['standard_price'],
                            'standard_price_tax' => $invoice_line['invoiceline']['standard_price_tax'],
                            'total' => $invoice_line['invoiceline']['total'],
                            'total_tax' => $invoice_line['invoiceline']['total_tax'],
                            'tax_percent' => $invoice_line['invoiceline']['tax_percent'],
                            'tax_code' => $invoice_line['invoiceline']['tax_code'],
                            'status' => $invoice_line['invoiceline']['status'],
                            'ownership_id' => $invoice_line['invoiceline']['ownership_id'],
                            'active' => $invoice_line['invoiceline']['active'],
                            'ezy_vet_created_at' => $invoice_line['invoiceline']['created_at'],
                            'ezy_vet_modified_at' => $invoice_line['invoiceline']['modified_at']
                        ];

                        $new_line = InvoiceLine::create($resource_to_save);

                        echo "Invoice line " . $resource_to_save['id'] . " saved, for the invoice $invoice_id.\r\n";

                        return $resource_to_save;
                    }

                }, $list);
            }

        } catch (\Throwable $e) {
            echo "Error for invoice_id $invoice_id, " . $e->getMessage() . "\r\n";;
        }
    }

    /**
     * Pull payment methods from EzyVet
     *
     * It is saving the payment methods in the app DB in the table payment_methods.
     *
     * @return void
     */
    public function pullPaymentMethods(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            DB::table('payment_methods')->truncate();

            $list_page_total = 1;

            for ($i = 1; $i <= $list_page_total; $i++) {

                $ezyvet_list = $this->ezyvet_client->getPaymentMethods($i);

                $list_page_total = $ezyvet_list['meta']['items_page_total'];

                $list = $ezyvet_list['items'];

                echo "Payment methods page $i pulled.\r\n";

                $list_pulled = array_map(function ($payment_method) {
                    PaymentMethod::create([
                        'id' => $payment_method['paymentmethod']['id'],
                        'name' => $payment_method['paymentmethod']['name'],
                        'uses_eftpos_machine' => $payment_method['paymentmethod']['uses_eftpos_machine'],
                        'type' => $payment_method['paymentmethod']['type'],
                        'commission_rate' => $payment_method['paymentmethod']['commission_rate'],
                        'surcharge_amount' => $payment_method['paymentmethod']['surcharge_amount'],
                        'surcharge_type' => $payment_method['paymentmethod']['surcharge_type'],
                        'ezyvet_created_at' => $payment_method['paymentmethod']['created_at'],
                        'ezyvet_modified_at' => $payment_method['paymentmethod']['modified_at'],
                    ]);

                    echo "Payment methos " . $payment_method['paymentmethod']['id'] . " saved.\r\n";
                }, $list);
            }

            DB::connection()->getPdo()->commit();

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            echo $e->getMessage();
        }
    }

}
