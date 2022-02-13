<?php

namespace App\Console\Commands;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\NotificationSettings;
use App\Models\Pet;
use App\Models\PetMembershipPlan;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Class EzyVetMigrate
 *
 * Migrate data from EzyVet to app DB
 *
 * @package App\Console\Commands
 */
class EzyVetMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ezyvet:migrate {data_to_migrate?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate items as Contacts or Animals to app DB.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $data_to_migrate = $this->argument('data_to_migrate');
        $ezyvet_client = new EzyVetClient(new EzyVetToken());

        switch ($data_to_migrate) {
            case 'contacts':
                $contacts = $ezyvet_client->getContacts();
                echo "Contacts pulled from EzyVet.\r\n";

                $contact_details = array_reduce($ezyvet_client->getContactDetails(), function($result, $detail) {
                    $result[$detail['contactdetail']['id']] = $detail['contactdetail'];
                    return $result;
                });
                echo "Contact details pulled from EzyVet.\r\n";

                $address = array_reduce($ezyvet_client->getAddresses(), function($result, $address) {
                    $result[$address['address']['id']] = $address['address'];
                    return $result;
                });
                echo "Addresses pulled from EzyVet.\r\n";

                $this->storeUsers($contacts, $contact_details, $address);

                echo "Contacts migrated successfully.\r\n";

                break;

            case 'animals':
                $animals = $ezyvet_client->getAnimals();
                echo "Animals pulled from EzyVet.\r\n";

                $this->storePets($animals);

                echo "Animals migrated successfully.\r\n";
                break;

            default:
                echo "Specify what data you are migrating.\r\n" .
                    "contacts\r\n" .
                    "animals\r\n";
                break;
        }

        Log::info("php artisan ezyvet:migrate $data_to_migrate ran successfully. ");

        return 0;
    }

    /**
     * Store new users
     *
     * @param array $contacts
     * @param array $contact_details
     * @param array $addresses
     *
     * @return void
     */
    private function storeUsers(array $contacts, array $contact_details, array $addresses): void
    {
        foreach ($contacts as $contact) {
            $email = '';
            $ezyvet_email_id = 0;
            $phone_number = '';
            $ezyvet_number_id = 0;
            $address = $addresses[$contact['contact']['address_physical']] ?? [];

            foreach ($contact['contact']['contact_detail_list'] as $detail_id) {

                if ($contact_details[$detail_id]['contact_detail_type_id'] == 1) {
                    $email = $contact_details[$detail_id]['value'];
                    $ezyvet_email_id = $contact_details[$detail_id]['id'];
                } elseif ($contact_details[$detail_id]['contact_detail_type_id'] == 3) {
                    $phone_number = $contact_details[$detail_id]['value'];
                    $ezyvet_number_id = $contact_details[$detail_id]['id'];
                }

            }

            $existing_user = User::where('email', $email)->first();

            if (!$existing_user && !empty($email)) {
                $new_user = new User();

                $new_user->role = 'pet_parent';
                $new_user->first_name = $contact['contact']['first_name'];
                $new_user->last_name = $contact['contact']['last_name'];
                $new_user->email = $email;
                $new_user->phone_number = $phone_number ?: null;
                $new_user->password = Hash::make('P4p4y4p3t');
                $new_user->accepts_legal = 1;
                $new_user->accepts_sms = 1;
                $new_user->ezyvet_contact_id = $contact['contact']['id'];
                $new_user->ezyvet_contact_code = $contact['contact']['code'];
                $new_user->ezyvet_contact_detail_email_id = $ezyvet_email_id ?: null;
                $new_user->ezyvet_contact_detail_phone_number_id = $ezyvet_number_id ?: null;

                $new_user->save();

                NotificationSettings::create([
                    'user_id'                           => $new_user->id,
                    'appointments_email'                => true,
                    'appointments_sms'                  => false,
                    'appointments_push_notification'    => true,
                    'subscription_email'                => true,
                    'subscription_sms'                  => false,
                    'subscription_push_notification'    => true,
                ]);

                echo "User with email $email saved.\r\n";

                if (isset($address['street_1']) && !empty(trim($address['street_1']))) {
                    UserAddress::create([
                        'user_id' => $new_user->id,
                        'type' => 'Physical',
                        'name' => 'Physical',
                        'main' => true,
                        'address' => $address['street_1'],
                        'address2' => $address['street_2'],
                        'city' => $address['city'],
                        'state_code' => substr($address['state'], 0, 2),
                        'zip_code' => $address['post_code'],
                        'ezyvet_address_id' => $address['id']
                    ]);

                    echo "Address for user with email $email saved.\r\n";
                }

            }

        }
    }

    /**
     * Store new pets
     *
     * @param array $animals
     *
     * @return void
     */
    private function storePets(array $animals): void
    {
        foreach ($animals as $animal) {
            $existing_pet = Pet::where('ezyvet_animal_id', $animal['animal']['id'])->first();
            $user = User::where('ezyvet_contact_id', $animal['animal']['contact_id'])->first();

            if (!$existing_pet && $user) {
                $new_pet = new Pet();

                $new_pet->name = $animal['animal']['name'];
                $new_pet->pet_specie_id = $animal['animal']['specie_id'] ?? null;
                $new_pet->pet_breed_id = $animal['animal']['breed_id'] ?: null;
                $new_pet->pet_sex_id = $animal['animal']['sex_id'] ?? null;
                $new_pet->age = null;
                $new_pet->weight = !empty($animal['animal']['weight']) ? $animal['animal']['weight'] : null;
                $new_pet->microchip_id = $animal['animal']['microchip_id'] ?? null;
                $new_pet->birthday = !empty($animal['animal']['birthday']) ? date("Y-m-d", strtotime($animal['animal']['birthday'])) : null;
                $new_pet->adoption_date = null;
                $new_pet->experienced_aggression = $animal['animal']['is_hostile'] ?? false;
                $new_pet->insurance = false;
                $new_pet->favorite_toy = null;
                $new_pet->favorite_treat = null;
                $new_pet->photo_url = null;
                $new_pet->notes = $animal['animal']['notes'];
                $new_pet->ezyvet_animal_id = $animal['animal']['id'];
                $new_pet->ezyvet_animal_code = intval($animal['animal']['code']) < 2000000000 ? intval($animal['animal']['code']) : 0;

                $new_pet->save();

                $new_pet->parents()->attach($user->id);

                // Initial membership plan
                PetMembershipPlan::create([
                    'pet_id'                => $new_pet->id,
                    'membership_plan_id'    => 1,
                    'status'                => 'active',
                    'init_date'             => date('Y-m-d'),
                ]);

                echo "Animal with name " . $new_pet->name . " for the user with email " . $user->email . " was saved.\r\n";
            }

        }

        DB::statement("
            UPDATE pets P
            INNER JOIN pet_breeds B
            ON P.pet_breed_id = B.id
            SET P.pet_specie_id = B.pet_specie_id
            WHERE ISNULL(P.pet_specie_id)
        ");
    }
}
