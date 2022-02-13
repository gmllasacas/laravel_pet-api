<?php

namespace App\Repositories;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\Helpers;
use App\Classes\PayJunctionHelper;
use App\Exceptions\CouldNotCreateANewPetException;
use App\Exceptions\CouldNotUpdateAPetException;
use App\Exceptions\EzyVetClientCouldNotCreateANewAnimalException;
use App\Exceptions\EzyVetClientCouldNotUpdateAnAnimalException;
use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use App\Exceptions\TransactionDeclinedException;
use App\Exceptions\VaultNotAvailableInPayJunctionException;
use App\Models\MembershipPlan;
use App\Models\PaymentTransaction;
use App\Models\Pet;
use App\Models\ExperienceQuestion;
use App\Models\PetCalmingOption;
use App\Models\PetInsurance;
use App\Models\PetMembershipPlan;
use App\Models\PetTrait;
use App\Models\PjPaymentMethod;
use App\Models\PreviousVet;
use App\Models\PetPreVisitPlan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PetRepository
{
    /**
     * @var Pet
     */
    protected $model;

    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * PetRepository constructor.
     *
     * @param Pet $pet
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(Pet $pet, EzyVetClient $ezyvet_client)
    {
        $this->model = $pet;
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Set a new pet model into de model attribute
     *
     * @param Pet $pet
     */
    public function setPet(Pet $pet)
    {
        $this->model = $pet;
    }

    /**
     * Create a new pet profile
     *
     * @param array $data
     *
     * @return int
     *
     * @throws CouldNotCreateANewPetException
     */
    public function create(array $data): int
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $notes = [];

            $pet_calming_options = array_reduce($data['pet_calming_options'] ?? [], function ($result = [], $option) {
                $result[] = (PetCalmingOption::find($option['pet_calming_option_id']))->name;
                return $result;
            });

            if (!empty($pet_calming_options)) {
                $notes['pet_calming_options'] = $pet_calming_options;
            }

            $pet_traits = array_reduce(
                isset($data['pet_traits']) ? $data['pet_traits'] : [],
                function($result = [], $option){
                    $pet_trait = PetTrait::find($option['pet_trait_id']);

                    if (!isset($result[$pet_trait->type])) {
                        $result[$pet_trait->type] = [];
                    }

                    $result[$pet_trait->type][] = $pet_trait->name;
                    return $result;
                }
            );

            if (!empty($pet_traits)) {
                $notes['pet_traits'] = $pet_traits;
            }

            $previous_vet = [];

            if (isset($data['previous_vet'])) {
                $previous_vet['name']           = $data['previous_vet']['name'] ?? null;
                $previous_vet['address']        = $data['previous_vet']['address'] ?? null;
                $previous_vet['phone_number']   = $data['previous_vet']['phone_number'] ?? null;

                $notes['previous_vet'] = $previous_vet;
            }

            if (isset($data['experienced_aggression'])) {
                $notes['experienced_aggression'] = $data['experienced_aggression'];
            }

            $membership_plan = MembershipPlan::find(1);
            $notes['membership_plan'] = $membership_plan->name;

            $this->model->name = $data['name'];
            $this->model->pet_specie_id = $data['specie_id'];
            $this->model->pet_breed_id = $data['breed_id'];
            $this->model->pet_sex_id = $data['sex_id'];
            $this->model->age = $data['age'] ?? null;
            $this->model->weight = $data['weight'] ?? null;
            $this->model->microchip_id = $data['microchip_id'] ?? null;
            $this->model->birthday = isset($data['birthday']) ? date("Y-m-d", strtotime($data['birthday'])) : null;
            $this->model->adoption_date = isset($data['adoption_date']) ? date("Y-m-d", strtotime($data['adoption_date'])) : null;
            $this->model->experienced_aggression = $data['experienced_aggression'] ?? null;
            $this->model->insurance = $data['insurance'] ?? false;
            $this->model->favorite_toy = $data['favorite_toy'] ?? null;
            $this->model->favorite_treat = $data['favorite_treat'] ?? null;
            $this->model->photo_url = $data['photo_url'] ?? null;
            $this->model->notes = json_encode($notes);
            $this->model->is_secondary_authorized_person = isset($data['is_secondary_authorized_person']) ? $data['is_secondary_authorized_person'] : false;
            $this->model->secondary_authorized_person_name = isset($data['is_secondary_authorized_person']) ? $data['secondary_authorized_person_name'] : '';

            $ezyvet_animal_data = $this->ezyvet_client->createAnimal($data['ezyvet_contact_id'], $this->model);

            $this->model->ezyvet_animal_id = $ezyvet_animal_data['id'];
            $this->model->ezyvet_animal_code = $ezyvet_animal_data['code'];

            $this->model->save();
            $this->model->refresh();

            $data['pet_traits'] = $data['pet_traits'] ?? null;

            if ($data['pet_traits'] and count($data['pet_traits']) > 0) {
                foreach ($data['pet_traits'] as $pet_trait) {
                    $this->model->traits()->attach($pet_trait);
                }
            }

            $data['pet_calming_options'] = $data['pet_calming_options'] ?? null;

            if ($data['pet_calming_options'] and count($data['pet_calming_options']) > 0) {
                foreach ($data['pet_calming_options'] as $pet_calming_option) {
                    $this->model->calming_options()->attach($pet_calming_option);
                }
            }

            $this->model->parents()->attach($data['user_id']);

            $previous_vet['pet_id'] = $this->model->id;
            PreviousVet::create($previous_vet);

            // Initial membership plan
            PetMembershipPlan::create([
                'pet_id'                => $this->model->id,
                'membership_plan_id'    => 1,
                'status'                => 'active',
                'init_date'             => date('Y-m-d'),
            ]);

            //Empty Pre-visit plan
            $this->createPreVisitPlan([
                'ezyvet_animal_id' => $ezyvet_animal_data['id'],
                'active' => 1,
                'notes' => 'Pre-visit plan'
            ]);

            DB::connection()->getPdo()->commit();

            Log::info(
                'Creating pet profile: Pet profile created successfully, ' .
                'data: ' . json_encode($data)
            );

            return $this->model->id;
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet profile: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewPetException($message);
        } catch (EzyVetClientCouldNotCreateANewAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet profile: Error creating a new EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewPetException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet profile: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewPetException($message);
        }
    }

    /**
     * Update a pet profile
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function update(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $notes = json_decode($this->model->notes, true);

            $pet_calming_options = array_reduce(
                isset($data['pet_calming_options']) ? $data['pet_calming_options'] : [],
                function($result = [], $option){
                    $result[] = (PetCalmingOption::find($option['pet_calming_option_id']))->name;
                    return $result;
                }
            );

            if (!empty($pet_calming_options)) {
                $notes['pet_calming_options'] = $pet_calming_options;
            }

            $pet_traits = array_reduce(
                isset($data['pet_traits']) ? $data['pet_traits'] : [],
                function($result = [], $option){
                    $pet_trait = PetTrait::find($option['pet_trait_id']);

                    if (!isset($result[$pet_trait->type])) {
                        $result[$pet_trait->type] = [];
                    }

                    $result[$pet_trait->type][] = $pet_trait->name;
                    return $result;
                }
            );

            if (!empty($pet_traits)) {
                $notes['pet_traits'] = $pet_traits;
            }

            $previous_vet = [];

            if (isset($data['previous_vet'])) {
                $previous_vet['name']           = $data['previous_vet']['name'] ?? null;
                $previous_vet['address']        = $data['previous_vet']['address'] ?? null;
                $previous_vet['phone_number']   = $data['previous_vet']['phone_number'] ?? null;

                $notes['previous_vet'] = $previous_vet;
            }

            if (isset($data['experienced_aggression'])) {
                $notes['experienced_aggression'] = $data['experienced_aggression'];
            }

            $this->model->name = $data['name'] ?? $this->model->name;
            $this->model->pet_specie_id = $data['specie_id'] ?? $this->model->pet_specie_id;
            $this->model->pet_breed_id = $data['breed_id'] ?? $this->model->pet_breed_id;
            $this->model->pet_sex_id = $data['sex_id'] ?? $this->model->pet_sex_id;
            $this->model->age = $data['age'] ?? $this->model->age;
            $this->model->weight = $data['weight'] ?? $this->model->weight;
            $this->model->microchip_id = $data['microchip_id'] ?? $this->model->microchip_id;
            $this->model->birthday = isset($data['birthday']) ? date("Y-m-d", strtotime($data['birthday'])) : $this->model->birthday;
            $this->model->adoption_date = isset($data['adoption_date']) ? date("Y-m-d", strtotime($data['adoption_date'])) : $this->model->adoption_date;
            $this->model->experienced_aggression = array_key_exists('experienced_aggression', $data) ? $data['experienced_aggression'] : $this->model->experienced_aggression;
            $this->model->insurance = $data['insurance'] ?? $this->model->insurance;
            $this->model->favorite_toy = $data['favorite_toy'] ?? $this->model->favorite_toy;
            $this->model->favorite_treat = $data['favorite_treat'] ?? $this->model->favorite_treat;
            $this->model->photo_url = array_key_exists('photo_url', $data) ? $data['photo_url'] : $this->model->photo_url;
            $this->model->notes = json_encode($notes);
            $this->model->is_secondary_authorized_person = array_key_exists('is_secondary_authorized_person', $data) ? $data['is_secondary_authorized_person'] : $this->model->is_secondary_authorized_person;

            if ($this->model->is_secondary_authorized_person) {
                $this->model->secondary_authorized_person_name = array_key_exists('secondary_authorized_person_name', $data) ?
                                                                 $data['secondary_authorized_person_name'] :
                                                                 $this->model->secondary_authorized_person_name;
            } else {
                $this->model->secondary_authorized_person_name = '';
            }

            $this->ezyvet_client->updateAnimal($this->model);

            $this->model->save();
            $this->model->refresh();

            $data['pet_traits'] = $data['pet_traits'] ?? null;

            if ($data['pet_traits'] and count($data['pet_traits']) > 0) {
                $this->model->traits()->detach();

                foreach ($data['pet_traits'] as $pet_trait) {
                    $this->model->traits()->attach($pet_trait);
                }
            }

            $data['pet_calming_options'] = $data['pet_calming_options'] ?? null;

            if ($data['pet_calming_options'] and count($data['pet_calming_options']) > 0) {
                $this->model->calming_options()->detach();

                foreach ($data['pet_calming_options'] as $pet_calming_option) {
                    $this->model->calming_options()->attach($pet_calming_option);
                }
            }

            $previous_vet_model = PreviousVet::where('pet_id', $this->model->id)->first();

            if (!$previous_vet_model) {
                $previous_vet_model = new PreviousVet();
                $previous_vet_model->pet_id = $this->model->id;
            }

            $previous_vet_model->name = isset($previous_vet['name']) ? $previous_vet['name'] : $previous_vet_model->name;
            $previous_vet_model->address = isset($previous_vet['address']) ? $previous_vet['address'] : $previous_vet_model->address;
            $previous_vet_model->phone_number = isset($previous_vet['phone_number']) ? $previous_vet['phone_number'] : $previous_vet_model->phone_number;

            $previous_vet_model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet profile: Pet profile updated successfully, ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Update the pet experience
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function updateExperience(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $notes = json_decode($this->model->notes, true);

            if (array_key_exists('experience_questions', $data) and count($data['experience_questions']) > 0) {
                foreach ($data['experience_questions'] as $experience_question) {
                    $exp_model = new ExperienceQuestion();
                    $experience_question['pet_id'] = $this->model->id;
                    $exp_model->fill($experience_question);
                    $exp_model->save();
                }

                if ($data['experience_questions'] and count($data['experience_questions']) > 0) {
                    $notes['experience_questions'] = $data['experience_questions'];
                }

                $this->model->notes = json_encode($notes);
            }

            $this->ezyvet_client->updateAnimal($this->model);

            $this->model->save();
            $this->model->refresh();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet experience: Pet experience updated successfully, ' .
                'data: ' . json_encode($data)
            );
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet experience: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet experience: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet experience: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Create the pre-visit plan of a pet
     *
     * @param array $data
     *
     * @return int
     *
     * @throws CouldNotCreateANewPetException
     */
    public function createPreVisitPlan(array $data): int
    {
        try {
            //DB::connection()->getPdo()->beginTransaction();

            $previsit_model = new PetPreVisitPlan();
            $previsit_plan['pet_id'] = $this->model->id;
            $previsit_plan['notes'] = $data['notes'];
            $previsit_plan['active'] = $data['active'];

            $comm_data = [];
            $comm_data['associated_type'] = 'Animal';
            $comm_data['associated_id'] = $data['ezyvet_animal_id'];
            $comm_data['contact_detail_type_id'] = 1;
            $comm_data['communicating_type'] = 'Animal';
            $comm_data['communicating_id'] = $data['ezyvet_animal_id'];
            $comm_data['destination'] = 'test@test.com';
            $comm_data['direction'] = 'Incoming';
            $comm_data['user_resource'] = 5;
            $comm_data['content'] = $data['notes'];
            $comm_data['content_format'] = 'PlainText';
            $comm_data['status'] = 'Done';

            $communication = $this->ezyvet_client->createCommunication($comm_data);

            $previsit_plan['ezyvet_communication_id'] = $communication['id'];

            $previsit_model->fill($previsit_plan);
            $previsit_model->save();
            $previsit_model->refresh();

            //DB::connection()->getPdo()->commit();

            Log::info(
                'Creating pet pre-visit plan: Pet pre-visit plan created successfully, ' .
                'data: ' . json_encode($data)
            );

            return $previsit_model->id;
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            //DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet pre-visit plan: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewPetException($message);
        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            //DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet pre-visit plan: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewPetException($message);
        } catch (\Throwable $e) {
            //DB::connection()->getPdo()->rollBack();

            $message = 'Creating pet pre-visit plan: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);
            throw new CouldNotCreateANewPetException($message);
        }
    }

    /**
     * Update the pre-visit plan of a pet
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function updatePreVisitPlan(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $previsit_model = PetPreVisitPlan::find($data['id']);
            $previsit_model->notes = $data['notes'];

            $this->ezyvet_client->updatePreVisitPlan($data);

            $previsit_model->save();
            $previsit_model->refresh();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet pre-visit plan: Pet pre-visit plan updated successfully, ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet pre-visit plan: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet pre-visit: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet pre-visit plan: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Get the pre-visit plan of a pet
     *
     * @param array $data
     *
     * @return array
     *
     * @throws CouldNotUpdateAPetException
     */
    public function getPreVisitPlan(array $data): array
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $previsit_model = PetPreVisitPlan::find($data['id']);

            $ezyvet_previsit_data = $this->ezyvet_client->getPreVisitPlan($data);

            $previsit_model->notes = $ezyvet_previsit_data['notes'];
            $previsit_model->save();
            $previsit_model->refresh();

            $response['pet']['id'] = $this->model->id;
            $response['pet']['microchip_id'] = $this->model->microchip_id;
            $response['pet']['name'] = $this->model->name;
            $response['pet']['image'] = Helpers::getPetImageForPdf($this->model);
            $response['previsit']['plan'] = $previsit_model->notes;
            $response['previsit']['date'] = $previsit_model->created_at->format('m/d/Y');

            DB::connection()->getPdo()->commit();

            Log::info(
                'Getting the pet pre-visit plan: Pet pre-visit plan fetched successfully, ' .
                'data: ' . json_encode($data)
            );

            return $response;
        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Getting the pet pre-visit plan: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Getting the pet pre-visit: Error getting an EzyVet attachment, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Getting the pet pre-visit plan: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Update the membership plan for a pet
     *
     * @param int $membership_plan_id
     * @param float $membership_value
     * @param string $init_date
     * @param PjPaymentMethod $payment_method
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function updateMembershipPlan(
        int $membership_plan_id,
        float $membership_value,
        string $init_date,
        PjPaymentMethod $payment_method
    ): void
    {
        $new_membership_data = [
            'pet_id' => $this->model->id,
            'membership_plan_id' => $membership_plan_id,
            'status' => 'pending',
            'init_date' => $init_date,
            'exp_date' => date('Y-m-d', strtotime('+ 1 year', strtotime($init_date)))
        ];

        try {
            DB::connection()->getPdo()->beginTransaction();

            if ($membership_value > 0) {
                $pj = new PayJunctionHelper($payment_method->user);
                $transaction = $pj->createTransaction(
                    $membership_value,
                    $payment_method->vault_id,
                    $payment_method->user->id,
                    PaymentTransaction::TYPE_MEMBERSHIP
                );

                $new_membership_data['transaction_id'] = $transaction->transaction_id;

                if ($transaction->status == 'DECLINED') {
                    throw new TransactionDeclinedException();
                }
            }

            if ($init_date <= date('Y-m-d')) {
                PetMembershipPlan::where('pet_id', $this->model->id)
                    ->where('status', 'active')
                    ->update(['status' => 'inactive']);

                $notes = json_decode($this->model->notes, true);

                $membership_plan = MembershipPlan::find($membership_plan_id);
                $notes['membership_plan'] = $membership_plan->name;
                $this->model->notes = json_encode($notes);

                $this->ezyvet_client->updateAnimal($this->model);

                $this->model->save();

                $new_membership_data['status'] = 'active';
            }

            PetMembershipPlan::create($new_membership_data);

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet profile membership plan: Pet profile membership plan updated successfully, ' .
                'data: ' . json_encode($new_membership_data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile membership plan: Error getting EzyVet access token, ' .
                'data: ' . json_encode($new_membership_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile membership plan: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($new_membership_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (TransactionDeclinedException $e) {
            DB::connection()->getPdo()->commit();

            throw $e;

        } catch (VaultNotAvailableInPayJunctionException $e) {
            DB::connection()->getPdo()->rollBack();

            $payment_method->delete();

            $message = 'Updating pet profile membership plan: Vault error in PayJunction, ' .
                'data: ' . json_encode($new_membership_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw $e;

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile membership plan: Internal error, ' .
                'data: ' . json_encode($new_membership_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Set a insurance for a specific pet
     *
     * @param array $data
     *
     * @return PetInsurance
     *
     * @throws CouldNotUpdateAPetException
     */
    public function addInsurance(array $data): PetInsurance
    {
        $new_insurance_data = [
            'pet_id'            => $this->model->id,
            'carrier'           => $data['carrier'],
            'insurance_plan'    => $data['insurance_plan'],
            'member_id'         => $data['member_id'],
        ];

        try {
            DB::connection()->getPdo()->beginTransaction();

            $insurance = PetInsurance::create($new_insurance_data);

            $notes = json_decode($this->model->notes, true);
            $notes['insurance'] = [
                'carrier'           => $insurance->carrier,
                'insurance_plan'    => $insurance->insurance_plan,
                'member_id'         => $insurance->member_id,
            ];
            $this->model->notes = json_encode($notes);

            $this->ezyvet_client->updateAnimal($this->model);

            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet profile adding insurance: Pet profile membership plan updated successfully, ' .
                'data: ' . json_encode($new_insurance_data)
            );

            return $insurance;

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile adding insurance: Error getting EzyVet access token, ' .
                'data: ' . json_encode($new_insurance_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile adding insurance: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($new_insurance_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile adding insurance: Internal error, ' .
                'data: ' . json_encode($new_insurance_data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Update the insurance of a pet
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function updateInsurance(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $current_insurance = $this->model->currentInsurance();

            if (!$current_insurance) {
                throw new CouldNotUpdateAPetException('Insurance not found');
            }

            $current_insurance->carrier         = $data['carrier'];
            $current_insurance->insurance_plan  = $data['insurance_plan'];
            $current_insurance->member_id       = $data['member_id'];

            $notes = json_decode($this->model->notes, true);
            $notes['insurance'] = [
                'carrier'           => $current_insurance->carrier,
                'insurance_plan'    => $current_insurance->insurance_plan,
                'member_id'         => $current_insurance->member_id,
            ];
            $this->model->notes = json_encode($notes);

            $this->ezyvet_client->updateAnimal($this->model);

            $current_insurance->save();

            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet profile update insurance: Pet profile membership plan updated successfully, ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile update insurance: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile update insurance: Error updating an EzyVet Animal, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile update insurance: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }

    /**
     * Delete the insurance of a pet
     *
     * @return void
     *
     * @throws CouldNotUpdateAPetException
     */
    public function deleteInsurance(): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $current_insurance = $this->model->currentInsurance();

            if (!$current_insurance) {
                throw new CouldNotUpdateAPetException('Insurance not found');
            }

            $current_insurance->active = false;

            $notes = json_decode($this->model->notes, true);
            unset($notes['insurance']);
            $this->model->notes = json_encode($notes);

            $this->ezyvet_client->updateAnimal($this->model);

            $current_insurance->save();

            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating pet profile delete insurance: Pet profile membership plan updated successfully, ' .
                'pet_id: ' . $this->model->id
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile delete insurance: Error getting EzyVet access token, ' .
                'pet_id: ' . $this->model->id . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        } catch (EzyVetClientCouldNotUpdateAnAnimalException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile delete insurance: Error updating an EzyVet Animal, ' .
                'pet_id: ' . $this->model->id . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);

        }  catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating pet profile delete insurance: Internal error, ' .
                'pet_id: ' . $this->model->id . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAPetException($message);
        }
    }
}
