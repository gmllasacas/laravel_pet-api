<?php


namespace App\Repositories;


use App\Classes\EzyVet\EzyVetClient;
use App\Exceptions\CouldNotCreateANewUserException;
use App\Exceptions\CouldNotSendRecoveryPasswordEmailException;
use App\Exceptions\CouldNotUpdateAnUserException;
use App\Exceptions\EzyVetClientCouldNotCreateANewContactException;
use App\Exceptions\EzyVetClientCouldNotUpdateAContactException;
use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use App\Mail\RecoverPasswordMail;
use App\Mail\WelcomeMail;
use App\Models\NotificationSettings;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserRepository
{
    /**
     * @var User
     */
    protected $model;

    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * UserRepository constructor.
     *
     * @param User $user
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(User $user, EzyVetClient $ezyvet_client)
    {
        $this->model = $user;
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Set a new user model into the model attribute
     *
     * @param User $user
     */
    public function setUser(User $user)
    {
        $this->model = $user;
    }

    /**
     * Create a new user
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotCreateANewUserException
     */
    public function create(array $data): void
    {
        try {
            $this->model->role = $data['role'];
            $this->model->first_name = $data['first_name'];
            $this->model->last_name = $data['last_name'];
            $this->model->email = $data['email'];
            $this->model->password = $data['password'];
            $this->model->accepts_legal = $data['accepts_legal'];
            $this->model->accepts_sms = $data['accepts_sms'];

            $ezyvet_contact_data = $this->ezyvet_client->createContact($this->model);

            $this->model->ezyvet_contact_id = $ezyvet_contact_data['id'];
            $this->model->ezyvet_contact_code = $ezyvet_contact_data['code'];
            $this->model->ezyvet_contact_detail_email_id = $ezyvet_contact_data['contact_detail_list'][0] ?? null;

            $this->model->save();

            NotificationSettings::create([
                'user_id'                           => $this->model->id,
                'appointments_email'                => true,
                'appointments_sms'                  => false,
                'appointments_push_notification'    => true,
                'subscription_email'                => true,
                'subscription_sms'                  => false,
                'subscription_push_notification'    => true,
            ]);

            Mail::to($this->model->email)->send(new WelcomeMail($this->model->first_name));
            Log::info(
                'Welcome mail: Welcome mail sent successfully, ' .
                'User email: ' . $this->model->email
            );

            Log::info(
                'Creating user: User created successfully, ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            $message = 'Creating user: Error getting EzyVet access token, ' .
                       'data: ' . json_encode($data) . ', ' .
                       'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewUserException($message);

        } catch (EzyVetClientCouldNotCreateANewContactException $e) {
            $message = 'Creating user: Error creating a new EzyVet Contact, ' .
                       'data: ' . json_encode($data) . ', ' .
                       'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewUserException($message);

        } catch (\Throwable $e) {
            $message = 'Creating user: Internal error, ' .
                       'data: ' . json_encode($data) . ', ' .
                       'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewUserException($message);
        }
    }

    /**
     * Update an specific user
     *
     * The user in the object is the current logged user.
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotCreateANewUserException
     * @throws CouldNotUpdateAnUserException
     */
    public function update(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            if(array_key_exists('address', $data)){
                $address = UserAddress::where('user_id', $this->model->id)->where('main', true)->first();

                if (!$address) {
                    $address = new UserAddress();
                }

                $address->user_id = $this->model->id;
                $address->type = 'Physical';
                $address->name = 'Physical';
                $address->main = true;
                $address->address = array_key_exists('address', $data) ? ($data['address'] ?? '') : $address->address;
                $address->address2 = array_key_exists('address2', $data) ? ($data['address2'] ?? '') : $address->address2;
                $address->city = array_key_exists('city', $data) ? ($data['city'] ?? '') : $address->city;
                $address->state_code = array_key_exists('state_code', $data) ? ($data['state_code'] ?? '') : $address->state_code;
                $address->zip_code = array_key_exists('zip_code', $data) ? ($data['zip_code'] ?? '') : $address->zip_code;

                $address->save();
            }

            $this->model->first_name = $data['first_name'] ?? $this->model->first_name;
            $this->model->last_name = $data['last_name'] ?? $this->model->last_name;
            $this->model->image = array_key_exists('image', $data) ? $data['image'] : $this->model->image;
            $this->model->phone_number = array_key_exists('phone_number', $data) ? $data['phone_number'] : $this->model->phone_number;
            $this->model->preferred_location = array_key_exists('preferred_location', $data) ? $data['preferred_location'] : $this->model->preferred_location;

            if (!empty($this->model->ezyvet_contact_id)) {
                $ezyvet_data = $this->ezyvet_client->updateContact($this->model);

                if(array_key_exists('address', $data)){
                    $address->ezyvet_address_id = $ezyvet_data['address_physical'];
                    $address->save();
                }

                $this->model->ezyvet_contact_detail_email_id = $ezyvet_data['contact_detail_list'][0] ?? null;
                $this->model->ezyvet_contact_detail_phone_number_id = $ezyvet_data['contact_detail_list'][1] ?? null;
            }

            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating user: User updated successfully, ' .
                'data: ' . json_encode(array_merge($data, ['ezyvet_contact_id' => $this->model->ezyvet_contact_id]))
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating user: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewUserException($message);

        } catch (EzyVetClientCouldNotUpdateAContactException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating user: Error updating a EzyVet Contact, ' .
                'data: ' . json_encode(array_merge($data, ['ezyvet_contact_id' => $this->model->ezyvet_contact_id])) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnUserException($message);

        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating user: Internal error, ' .
                'data: ' . json_encode(array_merge($data, ['ezyvet_contact_id' => $this->model->ezyvet_contact_id])) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnUserException($message);
        }
    }

    /**
     * Send a recovery password email
     *
     * Generate a token with the specific scope and send the email with the
     * specific  token
     *
     * @return void
     *
     * @throws CouldNotSendRecoveryPasswordEmailException
     */
    public function sendRecoverPasswordEmail(): void
    {
        try {
            $recovery_token = $this->getRecoveryPasswordToken();

            $mail = new RecoverPasswordMail($recovery_token,$this->model->first_name);

            Mail::to($this->model->email)->send($mail);

            Log::info(
                'Recover Password: Recovery mail sent successfully, ' .
                'User email: ' . $this->model->email . ', ' .
                'Token: ' . $recovery_token
            );

        } catch (\Throwable $e) {
            $message = 'Recover Password: Internal error, ' .
                'User email: ' . $this->model->email . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSendRecoveryPasswordEmailException($message);
        }
    }

    /**
     * Return a token for recovery password
     *
     * @return string
     */
    public function getRecoveryPasswordToken(): string
    {
        return $this->model->createToken('authToken', ['user:reset-password'])->accessToken;
    }
}
