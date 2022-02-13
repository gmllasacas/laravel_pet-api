<?php

namespace App\Repositories;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\Helpers;
use App\Classes\PayJunctionHelper;
use App\Events\AppointmentPreVisitQuestionnaireFilled;
use App\Events\Appointments\AppointmentStored;
use App\Exceptions\CouldNotCancelAnAppointmentException;
use App\Exceptions\CouldNotCreateANewAppointmentException;
use App\Exceptions\CouldNotListAppointmentsException;
use App\Exceptions\CouldNotUpdateAnAppointmentException;
use App\Exceptions\EzyVetClientCouldNotCreateANewAppointmentException;
use App\Exceptions\EzyVetClientCouldNotUpdateAnAppointmentException;
use App\Exceptions\EzyVetTokenCouldNotGetANewTokenException;
use App\Exceptions\PaymentMethodNotAvailableException;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\PaymentTransaction;
use App\Models\Pet;
use App\Models\CheckInQuestion;
use App\Mail\AppointmentMail;
use App\Models\Location;
use BrandedCrate\PayJunction\Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentRepository
{
    /**
     * @var Appointment
     */
    protected $model;

    /**
     * @var EzyVetClient
     */
    protected $ezyvet_client;

    /**
     * AppointmentRepository constructor.
     *
     * @param Appointment $appointment
     * @param EzyVetClient $ezyvet_client
     */
    public function __construct(Appointment $appointment, EzyVetClient $ezyvet_client)
    {
        $this->model = $appointment;
        $this->ezyvet_client = $ezyvet_client;
    }

    /**
     * Set a new Appoint model into the model attribute
     *
     * @param Appointment $appointment
     *
     * @return void
     */
    public function setAppointment(Appointment $appointment): void
    {
        $this->model = $appointment;
    }

    /**
     * Return list of the appointments related to pets from a specific user
     *
     * @param int $user_id
     * @param int|null $pet_id
     *
     * @return mixed
     *
     * @throws CouldNotListAppointmentsException
     */
    public function getList(int $user_id, ?int $pet_id = null)
    {
        try {
            $query = $this->model->where('user_id', $user_id);

            if ($pet_id) {
                $query->where('pet_id', $pet_id);
            }

            return $query->get();

        } catch (\Throwable $e) {
            $message = 'List appointment: Error listing appointments, ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotListAppointmentsException($message);
        }
    }

    /**
     * Create a new appointment and return its appointment id
     *
     * @param array $data
     * @param Location $location
     *
     * @return int
     *
     * @throws CouldNotCreateANewAppointmentException
     */
    public function create(array $data, Location $location): int
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $pet = Pet::find($data['pet_id']);
            $appointment_type = AppointmentType::find($data['type_id']);

            $this->model->pet_id = $pet->id;
            $this->model->user_id = $data['user_id'];
            $this->model->location_id = $location->id;
            $this->model->type_id = $appointment_type->id;
            $this->model->status_id = $data['status_id'];
            $this->model->resource_id = $data['resource_id'];
            $this->model->start_at = strtotime($data['start_at'] . ' ' . $location->timezone);
            $this->model->duration = $appointment_type->default_duration * 60;
            $this->model->description = $data['description'] ?? '';
            $this->model->ezyvet_contact_id = $data['ezyvet_contact_id'];
            $this->model->ezyvet_contact_code = $data['ezyvet_contact_code'];
            $this->model->ezyvet_animal_id = $pet->ezyvet_animal_id;
            $this->model->ezyvet_animal_code = $pet->ezyvet_animal_code;

            $ezyvet_appointment_data = $this->ezyvet_client->createAppointment($this->model);

            $this->model->ezyvet_appointment_id = $ezyvet_appointment_data['id'];
            $this->model->ezyvet_consult_id = $ezyvet_appointment_data['consult_id'];
            $this->model->ezyvet_event_group = $ezyvet_appointment_data['event_group'];
            $this->model->destination_address = $ezyvet_appointment_data['destination_address'];

            $this->model->save();

            if ($this->model->status && $this->model->status->name == 'Confirmed') {
                $text = "Hi there! 👋 Your vet appointment is officially booked.";
                $link = config('frontend.web.url') . '/appointments';
                if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_sms) {
                    Helpers::sendSMS($this->model->user, $text . ' ' . $link);
                }
                if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_push_notification) {
                    NotificationRepository::addNotification($this->model->user->id, $text, 'Appointment Confirmed', 'Appointment', $link);
                }
                if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_email) {
                    $this->confirmationMail();
                }
            }

            $app_count = Appointment::query()->where('user_id', $data['user_id'])->count();
            if ($app_count == 1) {
                $text = "Please add your phone number to your profile in case we need to reach you. We'll also text you appointment notifications.";
                $link = config('frontend.web.url') . '/profile';
                NotificationRepository::addNotification($this->model->user->id, $text, 'Add Phone Number', 'General', $link);
            }

            DB::connection()->getPdo()->commit();

            event(new AppointmentStored($this->model));

            Log::info(
                'Creating an appointment: Appointment created successfully, ' .
                'data: ' . json_encode($data)
            );

            return $this->model->id;
        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating an appointment: Error getting EzyVet access token, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewAppointmentException($message);
        } catch (EzyVetClientCouldNotCreateANewAppointmentException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating an appointment: Error creating a new EzyVet Appointment, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCreateANewAppointmentException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Creating an appointment: Internal error, ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new \Exception($message);
        }
    }

    /**
     * Update an appointment
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAnAppointmentException
     */
    public function update(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            $pet = Pet::find($data['pet_id']);

            $old_status_id = $this->model->status_id;
            $this->model->pet_id = $pet->id;
            $this->model->status_id = $data['status_id'];
            $this->model->description = $data['description'] ?? $this->model->description;
            $this->model->ezyvet_animal_id = $pet->ezyvet_animal_id;
            $this->model->ezyvet_animal_code = $pet->ezyvet_animal_code;

            $check_in_questions = Appointment::find($this->model->id)->checkin_questions;
            if ($check_in_questions->count() > 0) {
                $data['notes'] = '=======' . \PHP_EOL . '- Check-in Questionnaire:' . \PHP_EOL;
                foreach ($check_in_questions as $check_in_question) {
                    $data['notes'] .= 'Q: ' . $check_in_question->question . \PHP_EOL . 'A: ' . $check_in_question->answer . \PHP_EOL;
                }
            }

            if (isset($data['notes'])) {
                $this->model->description =
                    $this->model->description ?
                    '- Appointment Concerns:' . \PHP_EOL . $this->model->description . \PHP_EOL . $data['notes'] :
                    '- Appointment Concerns:' . \PHP_EOL . $data['notes'];
            }

            $ezyvet_appointment_data = $this->ezyvet_client->updateAppointment($this->model);

            if ($old_status_id != $this->model->status_id) {
                if ($this->model->status && $this->model->status->name == 'Confirmed') {
                    $text = "Hi there! 👋 Your vet appointment is officially booked.";
                    $link = config('frontend.web.url') . '/appointments';
                    if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_sms) {
                        Helpers::sendSMS($this->model->user, $text . ' ' . $link);
                    }
                    if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_push_notification) {
                        NotificationRepository::addNotification($this->model->user->id, $text, 'Appointment Confirmed', 'Appointment', $link);
                    }
                    if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_email) {
                        $this->confirmationMail();
                    }
                }
            }
            $this->model->save();

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating an appointment: Appointment updated successfully, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data)
            );
        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating an appointment: Error getting EzyVet access token, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnAppointmentException($message);
        } catch (EzyVetClientCouldNotUpdateAnAppointmentException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating an appointment: Error updating a EzyVet Appointment, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnAppointmentException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating an appointment: Internal error, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new \Exception($message);
        }
    }

    /**
     * Cancel an appointment
     *
     * @param string $cancellation_reason
     *
     * @return void
     *
     * @throws CouldNotCancelAnAppointmentException
     */
    public function cancel(string $cancellation_reason): void
    {
        try {
            $time_difference = $this->model->start_at - time();

            //if less than 24h
            $secondsIn24h = 24 * 60 * 60;
            if ($time_difference <= $secondsIn24h) {
                $late_cancellation_fee = config('services.appointments.late_cancellation_fee');
                $text = "Your vet appointment at " . config('app.name') . " is canceled less than 24-hours in advance. You have been charged $"
                    . $late_cancellation_fee;


                $payment_method = PaymentMethodRepository::getDefaultPaymentMethod($this->model->user->id);

                if ($payment_method) {
                    $pj = new PayJunctionHelper($this->model->user);
                    $pj->createTransaction($late_cancellation_fee, $payment_method->vault_id, $this->model->user->id,
                        PaymentTransaction::TYPE_LATE_CANCELLATION);

                } else {
                    throw new PaymentMethodNotAvailableException('No payment method available');
                }

            } else {
                $text = "Your vet appointment at " . config('app.name') . " is canceled.";
            }

            $link = config('frontend.web.url') . '/appointments';

            if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_sms) {
                Helpers::sendSMS($this->model->user, $text.' '.$link);
            }

            if ($this->model->user->notification_settings && $this->model->user->notification_settings->appointments_push_notification) {
                NotificationRepository::addNotification($this->model->user->id, $text, 'Appointment Canceled', 'Appointment', $link);
            }

            $this->model->cancel = true;
            $this->model->cancellation_reason = 0;
            $this->model->cancellation_reason_text = $cancellation_reason;

            $ezyvet_appointment_data = $this->ezyvet_client->updateAppointment($this->model);

            $this->model->save();

            Log::info(
                'Cancelling an appointment: Appointment cancelled successfully, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'cancellation_reason: ' . $cancellation_reason
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e){
            $message = 'Cancelling an appointment: Error getting EzyVet access token, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'cancellation_reason: ' . $cancellation_reason . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCancelAnAppointmentException($message);

        } catch (EzyVetClientCouldNotUpdateAnAppointmentException $e) {
            $message = 'Cancelling an appointment: Error cancelling EzyVet Appointment, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'cancellation_reason: ' . $cancellation_reason . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotCancelAnAppointmentException($message);

        } catch (Exception $e) {
            $error = isset($e->getResponse()->errors[0]->message) ? $e->getResponse()->errors[0]->message : $e->getMessage();
            $message = 'PayJunction error: ' . $error .' '. $e->getCode();

            Log::error($message);

            throw $e;

        } catch (\Throwable $e) {
            $message = 'Cancelling an appointment: Internal error, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'cancellation_reason: ' . $cancellation_reason . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw $e;
        }
    }

    /**
     * Update the appointment check-in
     *
     * @param array $data
     *
     * @return void
     *
     * @throws CouldNotUpdateAnAppointmentException
     */
    public function updateCheckIn(array $data): void
    {
        try {
            DB::connection()->getPdo()->beginTransaction();

            if (array_key_exists('check_in_questions', $data) and count($data['check_in_questions']) > 0) {
                foreach ($data['check_in_questions'] as &$check_in_question) {
                    $chk_model = new CheckInQuestion();
                    $check_in_question['appointment_id'] = $this->model->id;
                    $chk_model->fill($check_in_question);
                    $chk_model->save();
                }
            }

            $pet = Pet::find($this->model->pet_id);
            $this->model->ezyvet_animal_id = $pet->ezyvet_animal_id;
            $this->model->ezyvet_animal_code = $pet->ezyvet_animal_code;
            $this->model->status_id = Config::get('ezyvet.appointment.status.previsit_questionnaire_filled');

            $check_in_questions = Appointment::find($this->model->id)->checkin_questions;
            if ($check_in_questions->count() > 0) {
                $data['notes'] = '=======' . \PHP_EOL . '- Check-in Questionnaire:' . \PHP_EOL;
                foreach ($check_in_questions as $check_in_question) {
                    $data['notes'] .= 'Q: ' . $check_in_question->question . \PHP_EOL . 'A: ' . $check_in_question->answer . \PHP_EOL;
                }
            }

            if (isset($data['notes'])) {
                $this->model->description =
                    $this->model->description ?
                    '- Appointment Concerns:' . \PHP_EOL . $this->model->description . \PHP_EOL . $data['notes'] :
                    '- Appointment Concerns:' . \PHP_EOL . $data['notes'];
            }

            $this->model->save();

            event(new AppointmentPreVisitQuestionnaireFilled($this->model));

            DB::connection()->getPdo()->commit();

            Log::info(
                'Updating the appointment check-in: Appointment updated successfully, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data)
            );

        } catch (EzyVetTokenCouldNotGetANewTokenException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating the appointment check-in: Error getting EzyVet access token, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnAppointmentException($message);
        } catch (EzyVetClientCouldNotUpdateAnAppointmentException $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating the appointment check-in: Error updating a EzyVet Appointment, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotUpdateAnAppointmentException($message);
        } catch (\Throwable $e) {
            DB::connection()->getPdo()->rollBack();

            $message = 'Updating the appointment check-in: Internal error, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'data: ' . json_encode($data) . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);

            throw new \Exception($message);
        }
    }

    /**
     * Sent the appointment confirmation mail
     *
     * @return void
     *
     * @throws Throwable
     */
    public function confirmationMail(): void
    {
        try {

            $mail_data['location'] = Location::where('active', '1')->first()->name;
            $mail_data['first_name'] = $this->model->user->first_name;
            $mail_data['pet'] = $this->model->pet->name;
            $mail_data['start_at'] = $this->model->start_at;
            $mail_data['timezone'] = $this->model->location->timezone;
            Mail::to($this->model->user->email)->send(new AppointmentMail($mail_data));

            Log::info(
                'Appointment confirmation mail: Sent successfully, ' .
                'appointment_id: ' . $this->model->id
            );
        } catch (\Throwable $e) {
            $message = 'Appointment confirmation mail: Internal error, ' .
                'appointment_id: ' . $this->model->id . ', ' .
                'error: ' . $e->getMessage();

            Log::error($message);
        }
    }

    /**
     * Return a available resource id for a specific date time
     *
     * If there are not available resources it returns 0,
     * the parameter is a unix timestamp date.
     *
     * @param int $start_at
     * @param int $end_at
     *
     * @return int
     */
    public function getAvailableResources(int $start_at, int $end_at): int
    {
        $resources = DB::select(DB::raw("
            SELECT 		V.resource_id, A.id
            FROM 		veterinarians V
            LEFT JOIN   appointments A
            ON			A.resource_id = V.resource_id
            AND         A.cancel = 0
            AND         (
                            (start_at < $end_at AND start_at + duration >= $end_at)
                            OR (start_at <= $start_at AND start_at + duration > $start_at)
                        )
            WHERE 		V.active = 1
            AND         V.id > 1
            AND 		V.resource_id IS NOT NULL
            AND 		ISNULL(A.id)
        "));

        $resources = json_decode(json_encode($resources), true);

        if (count($resources) > 0) {
            shuffle($resources);
            return $resources[0]['resource_id'];
        }

        return 0;
    }
}
