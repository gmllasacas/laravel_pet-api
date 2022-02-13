<?php


namespace App\Classes\EzyVet;


use App\Exceptions\EzyVetClientCouldNotCreateANewAnimalException;
use App\Exceptions\EzyVetClientCouldNotCreateANewAppointmentException;
use App\Exceptions\EzyVetClientCouldNotCreateANewCommunicationException;
use App\Exceptions\EzyVetClientCouldNotCreateANewContactException;
use App\Exceptions\EzyVetClientCouldNotPullDataException;
use App\Exceptions\EzyVetClientCouldNotPushDataException;
use App\Exceptions\EzyVetClientCouldNotUpdateAContactException;
use App\Exceptions\EzyVetClientCouldNotUpdateAnAnimalException;
use App\Exceptions\EzyVetClientCouldNotUpdateAnAppointmentException;
use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use App\Models\Appointment;
use App\Models\Pet;
use App\Models\User;
use App\Models\PetPreVisitPlan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class EzyVetClient
{
    /**
     * EzyVet create contact endpoint
     */
    const EZYVET_CREATE_CONTACT_ENDPOINT = '/contact';

    /**
     * EzyVet create animal endpoint
     */
    const EZYVET_ANIMAL_ENDPOINT = '/animal';

    /**
     * EzyVet create appointment endpoint
     */
    const EZYVET_APPOINTMENT_ENDPOINT = '/appointment';

    /**
     * EzyVet create attachment endpoint
     */
    const EZYVET_ATTACHMENT_ENDPOINT = '/attachment';

    /**
     * EzyVet create attachment endpoint
     */
    const EZYVET_COMMUNICATION_ENDPOINT = '/communication';


    /**
     * @var EzyVetToken
     */
    protected $ezyvet_token;

    /**
     * EzyVetClient constructor.
     *
     * @param EzyVetToken $ezyvet_token
     */
    public function __construct(EzyVetToken $ezyvet_token)
    {
        $this->ezyvet_token = $ezyvet_token;
    }

    /**
     * Create a new contact in EzyVet
     *
     * @param User $user
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotCreateANewContactException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function createContact(User $user): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post(
                        Config::get('ezyvet.url') . self::EZYVET_CREATE_CONTACT_ENDPOINT,
                        [
                            'first_name' => $user->first_name,
                            'last_name' => $user->last_name,
                            'contact_detail_list' => [
                                ['name' => 'Email', 'value' => $user->email, 'contact_detail_type_id' => 1],
                            ],
                        ]
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['contact'])) {
                throw new EzyVetClientCouldNotCreateANewContactException(json_encode($response_body));
            }

            return [
                'id'                    => $response_body['items'][0]['contact']['id'],
                'code'                  => $response_body['items'][0]['contact']['code'],
                'contact_detail_list'   => $response_body['items'][0]['contact']['contact_detail_list'],
            ];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotCreateANewContactException(
                'EzyVetClient: Error creating a new contact, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Update a contact in EzyVet
     *
     * @param User $user
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotUpdateAContactException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function updateContact(User $user): array
    {
        try {
            $contact_data = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'address_physical' => [
                    'street_1' => $user->addresses[0]->address ?? '',
                    'street_2' => $user->addresses[0]->address2 ?? '',
                    'city' => $user->addresses[0]->city ?? 'N/A',
                    'state' => $user->addresses[0]->state_code ?? '',
                    'post_code' => $user->addresses[0]->zip_code ?? '',
                ]
            ];

            $contact_data['contact_detail_list'][] = $user->ezyvet_contact_detail_email_id
                ? ['id' => $user->ezyvet_contact_detail_email_id]
                : ['name' => 'Email', 'value' => 'no_valid_' . $user->email, 'contact_detail_type_id' => 1];

            if ($user->phone_number && $user->phone_number != $user->getOriginal('phone_number')) {
                $contact_data['contact_detail_list'][] = ['name' => 'Phone Number', 'value' => $user->phone_number, 'contact_detail_type_id' => 3];
            } elseif ($user->ezyvet_contact_detail_phone_number_id) {
                $contact_data['contact_detail_list'][] = ['id' => $user->ezyvet_contact_detail_phone_number_id];
            }

            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'content-type' => 'application/merge-patch+json',
                    ])
                    ->patch(
                        Config::get('ezyvet.url') . self::EZYVET_CREATE_CONTACT_ENDPOINT . '/' . $user->ezyvet_contact_id,
                        $contact_data
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['contact'])) {
                throw new EzyVetClientCouldNotUpdateAContactException(json_encode($response_body));
            }

            return [
                'address_physical' => $response_body['items'][0]['contact']['address_physical'] ?? null,
                'contact_detail_list'   => $response_body['items'][0]['contact']['contact_detail_list'],
            ];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotUpdateAContactException(
                'EzyVetClient: Error updating the contact with ezyvet_contact_id ' . $user->ezyvet_contact_id . ', ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get all customer contacts from EzyVet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getContacts(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get(
                        Config::get('ezyvet.url') .
                        self::EZYVET_CREATE_CONTACT_ENDPOINT .
                        '?limit=200&active=1&is_business=0&is_supplier=0&is_customer=1&page=' . $page
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['contact'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return array_merge(
                $response_body['items'],
                ($page < $response_body['meta']['items_page_total']) ? $this->getContacts($page + 1) : []
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling contacts, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get all contact details from EzyVet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getContactDetails(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get(
                        Config::get('ezyvet.url') .
                        '/contactdetail?limit=200&page=' . $page
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['contactdetail'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return array_merge(
                $response_body['items'],
                ($page < $response_body['meta']['items_page_total']) ? $this->getContactDetails($page + 1) : []
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling contacts, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get all addresses sotred on EzyVet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAddresses(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get(
                        Config::get('ezyvet.url') .
                        '/address?limit=200&page=' . $page
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['address'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return array_merge(
                $response_body['items'],
                ($page < $response_body['meta']['items_page_total']) ? $this->getAddresses($page + 1) : []
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling addresses, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Create a new animal in EzyVet
     *
     * @param string|null $contact_id
     * @param Pet $pet
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotCreateANewAnimalException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function createAnimal(?string $contact_id, Pet $pet): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post(
                        Config::get('ezyvet.url') . self::EZYVET_ANIMAL_ENDPOINT,
                        [
                            'contact_id'        => $contact_id,
                            'name'              => $pet->name,
                            'species_id'        => $pet->pet_specie_id,
                            'breed_id'          => $pet->pet_breed_id,
                            'sex_id'            => $pet->pet_sex_id,
                            'weight'            => $pet->weight,
                            'microchip_number'  => $pet->microchip_id,
                            'date_of_birth'     => strtotime($pet->birthday),
                            'notes'             => $pet->notes,
                        ]
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['animal'])) {
                throw new EzyVetClientCouldNotCreateANewAnimalException(json_encode($response_body));
            }

            return [
                'id' => $response_body['items'][0]['animal']['id'],
                'code' => $response_body['items'][0]['animal']['code']
            ];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotCreateANewAnimalException(
                'EzyVetClient: Error creating a new animal, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Update an animal in EzyVet
     *
     * @param Pet $pet
     *
     * @return void
     *
     * @throws EzyVetClientCouldNotUpdateAnAnimalException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function updateAnimal(Pet $pet): void
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'content-type' => 'application/merge-patch+json'
                    ])
                    ->patch(
                        Config::get('ezyvet.url') . self::EZYVET_ANIMAL_ENDPOINT . '/' . $pet->ezyvet_animal_id,
                        [
                            'name'              => $pet->name,
                            'species_id'        => $pet->pet_specie_id,
                            'breed_id'          => $pet->pet_breed_id,
                            'sex_id'            => $pet->pet_sex_id,
                            'weight'            => $pet->weight ?? 0,
                            'microchip_number'  => $pet->microchip_id ?? '',
                            'date_of_birth'     => strtotime($pet->birthday),
                            'notes'             => $pet->notes,
                        ]
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['animal'])) {
                throw new EzyVetClientCouldNotUpdateAnAnimalException(json_encode($response_body));
            }

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotUpdateAnAnimalException(
                'EzyVetClient: Error updating an animal, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get all animals from EzyVet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAnimals(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get(
                        Config::get('ezyvet.url') .
                        '/animal?limit=200&active=1&page=' . $page
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['animal'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return array_merge(
                $response_body['items'],
                ($page < $response_body['meta']['items_page_total']) ? $this->getAnimals($page + 1) : []
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling animals, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Create a new attachment in EzyVet
     *
     * @param array $plan
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotCreateANewAnimalException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function createPreVisitPlan(array $plan): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $handle = fopen(base_path("documents/dummy.txt"), 'r');

                $response = Http::attach('file_data', $handle, 'file.txt')
                    ->withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post(
                        Config::get('ezyvet.url') . self::EZYVET_ATTACHMENT_ENDPOINT,
                        [
                            'record_type' => 'animal',
                            'record_id' => $plan['ezyvet_animal_id'],
                            'notes' => $plan['notes'],
                            'active' => $plan['active'],
                        ]
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['attachment'])) {
                throw new EzyVetClientCouldNotCreateANewAnimalException(json_encode($response_body));
            }

            return [
                'id' => $response_body['items'][0]['attachment']['id'],
            ];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotCreateANewAnimalException(
                'EzyVetClient: Error creating a new pre-visit plan, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Update an attachment in EzyVet
     *
     * @param array $plan
     *
     * @return void
     *
     * @throws EzyVetClientCouldNotUpdateAnAnimalException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function updatePreVisitPlan(array $plan): void
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'content-type' => 'application/merge-patch+json'
                    ])
                    ->patch(
                        Config::get('ezyvet.url') . self::EZYVET_ATTACHMENT_ENDPOINT . '/' . $plan['ezyvet_communication_id'],
                        [
                            'record_type' => 'animal',
                            'record_id' => $plan['ezyvet_animal_id'],
                            'notes' => $plan['notes'],
                        ]
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['attachment'])) {
                throw new EzyVetClientCouldNotUpdateAnAnimalException(json_encode($response_body));
            }

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotUpdateAnAnimalException(
                'EzyVetClient: Error updating an pre-visit plan, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get an attachment from EzyVet
     *
     * @param array $plan
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotUpdateAnAnimalException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPreVisitPlan(array $plan): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(
                        Config::get('ezyvet.url') . self::EZYVET_COMMUNICATION_ENDPOINT . '/' . $plan['ezyvet_communication_id']
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['communication'])) {
                throw new EzyVetClientCouldNotUpdateAnAnimalException(json_encode($response_body));
            }

            return [
                'notes' => $response_body['items'][0]['communication']['content'],
            ];
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotUpdateAnAnimalException(
                'EzyVetClient: Error getting the pre-visit plan, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Create an appointment on EzyVet Using its API
     *
     * @param Appointment $appointment
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotCreateANewAppointmentException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function createAppointment(Appointment $appointment): array
    {
        try {
            $appointment_data = [
                'start_at'          => $appointment->start_at,
                'duration'          => $appointment->duration,
                'type_id'           => $appointment->type_id,
                'status_id'         => $appointment->status_id,
                'animal_id'         => $appointment->ezyvet_animal_id,
                'contact_id'        => $appointment->ezyvet_contact_id,
                'sales_resource'    => $appointment->resource_id,
                'description'       => $appointment->description,
            ];

            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post(
                        str_replace('v1', 'v2', Config::get('ezyvet.url')) . self::EZYVET_APPOINTMENT_ENDPOINT,
                        $appointment_data
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['appointment'])) {
                throw new EzyVetClientCouldNotCreateANewAppointmentException(json_encode($response_body));
            }

            return $response_body['items'][0]['appointment'];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotCreateANewAppointmentException(
                'EzyVetClient: Error creating a new appointment, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Update an appointment on EzyVet Using its API
     *
     * @param Appointment $appointment
     *
     * @return mixed
     *
     * @throws EzyVetClientCouldNotUpdateAnAppointmentException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function updateAppointment(Appointment $appointment)
    {
        try {
            $appointment_data = [
                'status_id'                 => $appointment->status_id,
                'animal_id'                 => $appointment->ezyvet_animal_id,
                'description'               => $appointment->description,
                'cancel'                    => $appointment->cancel,
                'cancellation_reason'       => $appointment->cancellation_reason,
                'cancellation_reason_text'  => $appointment->cancellation_reason_text,
            ];

            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->patch(
                        str_replace('v1', 'v2', Config::get('ezyvet.url')) .
                        self::EZYVET_APPOINTMENT_ENDPOINT . '/' . $appointment->ezyvet_appointment_id,
                        $appointment_data
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['appointment'])) {
                throw new EzyVetClientCouldNotUpdateAnAppointmentException(
                    'EzyVetClient: Error updating an appointment, ' .
                    'appointment_id: ' . $appointment->id . ', ' .
                    json_encode($response_body)
                );
            }

            return $response_body['items'][0]['appointment'];

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotUpdateAnAppointmentException(
                'EzyVetClient: Error updating an appointment, ' .
                'appointment_id: ' . $appointment->id . ', ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull species list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPetSpecies(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/species?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['species'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling species, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull breed list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPetBreeds(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/breed?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['breed'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling breeds, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull pet sex list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPetSexList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/sex?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['sex'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling pet sex list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull pet problems list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPetProblems(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/presentingproblem?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['presentingproblem'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling pet problems list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull veterinarians list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getVeterinarians(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/user?is_vet=1&limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['user'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling veterinarians list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull appointments by specific field filter
     *
     * @param int $ezyvet_sales_resource
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAppointments(array $filter, int $page = 1): array
    {
        try {
            $query = "";
            foreach ($filter as $field => $value) {
                $query .= "&$field=$value";
            }

            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(
                        str_replace('v1', 'v2', Config::get('ezyvet.url')) .
                        self::EZYVET_APPOINTMENT_ENDPOINT .
                        "?limit=200&page=$page" .
                        $query
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling appointments, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull appointment types list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAppointmentTypeList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/appointmenttype?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['appointmenttype'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling appointment types list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull appointment status list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAppointmentStatusList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/appointmentstatus?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['appointmentstatus'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling appointment status list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull appointment resources list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getAppointmentResourcesList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/resource?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['resource'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling appointment resources list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull prescriptions list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPrescriptionsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/prescription?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['prescription'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling prescriptions list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull prescription items list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPrescriptionItemsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/prescriptionitem?limit=200&active=1&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['prescriptionitem'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling prescription items list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull product groups list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getProductGroupsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/productgroup?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['productgroup'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling product groups list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull products list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getProductsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/product?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['product'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling products list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull Consults list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getConsultsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/consult?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['consult'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling consults list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull Vaccinations list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getVaccinationsList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/vaccination?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['vaccination'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling vaccination list, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull Contact details types list
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getContactDetailsTypeList(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . '/contactdetailtype?limit=200&page=' . $page);

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['contactdetailtype'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling contact details type list, ' .
                $e->getMessage()
            );
        }
    }

    /**
    * Create a communication request on EzyVet Using its API
    *
    * @param array $data
    *
    * @return array
    *
    * @throws EzyVetClientCouldNotPushDataException
    * @throws EzyVetTokenCouldNotGetANewTokenException
    */
    public function createCommunication(array $data): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders(['Accept' => 'application/json'])
                    ->post(
                        Config::get('ezyvet.url') . '/communication',
                        $data
                    );

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['communication'])) {
                throw new EzyVetClientCouldNotPushDataException(json_encode($response_body));
            }

            return $response_body['items'][0]['communication'];
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPushDataException(
                'EzyVetClient: Error creating a new communication, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get payments by contact from Ezyvet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPayments(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 8; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . "/payment?limit=200&page=$page");

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        }  catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling payments, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get invoice by its specific contact_id
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getInvoice(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . "/invoice?active=1&limit=200&page=$page");

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        }  catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling invoices, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Get invoice lines by its id
     *
     * @param int $invoice_id
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getInvoiceLineByInvoice(int $invoice_id, int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . "/invoiceline?active=1&invoice_id=$invoice_id&limit=200&page=$page");

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        }  catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling invoice lines, ' .
                $e->getMessage()
            );
        }
    }

    /**
     * Pull the payment methods from EzyVet
     *
     * @param int $page
     *
     * @return array
     *
     * @throws EzyVetClientCouldNotPullDataException
     * @throws EzyVetTokenCouldNotGetANewTokenException
     */
    public function getPaymentMethods(int $page = 1): array
    {
        try {
            for ($i = 0; $i < 2; $i++) {
                $response = Http::withToken($this->ezyvet_token->getAccessToken())
                    ->withHeaders([
                        'Accept' => 'application/json',
                    ])
                    ->get(Config::get('ezyvet.url') . "/paymentmethod?active=1&limit=200&page=$page");

                $response_http_code = $response->status();

                // If the http code is different than unauthorized, continue
                if ($response_http_code == 200) {
                    break;
                }

                $this->ezyvet_token->refreshAccessToken();
            }

            $response_body = json_decode($response->body(), true);

            if (!isset($response_body['items']) || !isset($response_body['items'][0]['paymentmethod'])) {
                throw new EzyVetClientCouldNotPullDataException(json_encode($response_body));
            }

            return $response_body;

        }  catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            throw $e;

        } catch (\Throwable $e) {
            throw new EzyVetClientCouldNotPullDataException(
                'EzyVetClient: Error pulling the payment methods, ' .
                $e->getMessage()
            );
        }
    }

}
