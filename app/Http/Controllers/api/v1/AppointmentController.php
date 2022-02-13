<?php

namespace App\Http\Controllers\api\v1;

use App\Classes\Appointments\AvailabilityGrid;
use App\Exceptions\PaymentMethodNotAvailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CancelAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Requests\UpdateAppointmentCheckInRequest;
use App\Http\Resources\AppointmentCollection;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Location;
use App\Repositories\AppointmentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    /**
     * @var AppointmentRepository
     */
    protected $appointment_repository;

    /**
     * AppointmentController constructor.
     *
     * @param AppointmentRepository $appointment_repository
     */
    public function __construct(AppointmentRepository $appointment_repository)
    {
        $this->appointment_repository = $appointment_repository;
    }

    /**
     * List appointments by user logged pets
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->input();
        $pet_id = $filters['pet_id'] ?? null;

        if ($pet_id) {

            $pet = $request->user()->pets()->where('id', $request->pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

        }

        $appointments = $this->appointment_repository->getList($request->user()->id, $pet_id);

        return (new AppointmentCollection($appointments))->response()->setStatusCode(200);
    }

    /**
     * Store a new appointment
     *
     * @param StoreAppointmentRequest $request
     *
     * @return JsonResponse
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        try {
            $pet = $request->user()->pets()->where('id', $request->pet_id)->first();

            if (!$pet) {
                return response()->json(['message' => 'Pet not found'], 404);
            }

            $appointment_type = AppointmentType::find($request->type_id);

            if (!$appointment_type || $appointment_type->default_duration < 5) {
                return response()->json(['message' => 'Type not found'], 404);
            }

            // Currently just one location
            $location = Location::where('active', true)->first();

            $date = new \DateTime();
            $date->setTimezone(new \DateTimeZone($location->timezone));
            $current_date = $date->format('Y-m-d H:i:s');

            if ($request->start_at < $current_date) {
                return response()->json(['message' => "The start_at time must be greater than the current time"], 422);
            }

            $appointment_start_at = strtotime($request->start_at . ' ' . $location->timezone);
            $appointment_end_at = $appointment_start_at + ($appointment_type->default_duration * 60);

            $resource_id = $this->appointment_repository->getAvailableResources($appointment_start_at, $appointment_end_at);

            if (!$resource_id) {
                return response()->json(['message' => 'Veterinarians not available.'], 409);
            }

            $appointment_pet = Appointment::where('pet_id', $request->pet_id)
                ->where('cancel', 0)
                ->where('start_at', '<=', strtotime($request->start_at . ' ' . $location->timezone))
                ->whereRaw('(start_at + duration) > ?', [strtotime($request->start_at . ' ' . $location->timezone)])
                ->first();

            if ($appointment_pet) {
                return response()->json(['message' => 'Pet not available.'], 409);
            }

            $default_duration = (AppointmentType::find($request->type_id))->default_duration;
            $item_date = strtotime($request->start_at . ' ' . $location->timezone);

            $availability_grid = new AvailabilityGrid(
                $item_date,
                $item_date + (60 * 60 * 8),
                $default_duration,
                [],
                $location
            );

            if (!$availability_grid->checkOpenHour($item_date, $item_date + $default_duration)) {
                return response()->json(['message' => 'Open hour not available.'], 409);
            }

            $appointment_id = $this->appointment_repository->create(
                array_merge(
                    [
                        'user_id'               => $request->user()->id,
                        'resource_id'           => $resource_id,
                        'ezyvet_contact_id'     => $request->user()->ezyvet_contact_id,
                        'ezyvet_contact_code'   => $request->user()->ezyvet_contact_code
                    ],
                    $request->input()
                ),
                $location
            );

            return response()->json(
                [
                    'message'   => 'Appointment created successfully',
                    'id'        => $appointment_id
                ],
                200
            );
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Get a specific pet appointment
     *
     * @param Request $request
     * @param int $appointment_id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $appointment_id): JsonResponse
    {
        $appointment = Appointment::where('user_id', $request->user()->id)->where('id', $appointment_id)->first();

        if (!$appointment) {
            return response()->json(['message' => 'Pet appointment not found'], 404);
        }

        return (new AppointmentResource($appointment))->response()->setStatusCode(200);
    }

    /**
     * Update an specific appointment
     *
     * @param UpdateAppointmentRequest $request
     * @param int $appointment_id
     *
     * @return JsonResponse
     */
    public function update(UpdateAppointmentRequest $request, int $appointment_id): JsonResponse
    {
        try {
            $appointment = Appointment::where('user_id', $request->user()->id)
                ->where('id', $appointment_id)
                ->where('cancel', false)
                ->first();

            if (!$appointment) {
                return response()->json(['message' => 'Pet appointment not found'], 404);
            }

            if ($appointment->start_at < time()) {
                return response()->json(['message' => 'Pet appointment has a passed date'], 409);
            }

            $this->appointment_repository->setAppointment($appointment);
            $this->appointment_repository->update($request->input());

            return response()->json(['message' => 'Appointment updated successfully'], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Cancel a specific appointment
     *
     * @param CancelAppointmentRequest $request
     *
     * @return JsonResponse
     */
    public function cancel(CancelAppointmentRequest $request): JsonResponse
    {
        try {
            $data = $request->input();

            $appointment = Appointment::where('user_id', $request->user()->id)->where('id', $data['appointment_id'])->first();

            if (!$appointment) {
                return response()->json(['message' => 'Pet appointment not found'], 404);
            }

            if ($appointment->start_at < time()) {
                return response()->json(['message' => 'Pet appointment has a passed date'], 409);
            }

            if (!$appointment->cancel) {
                $this->appointment_repository->setAppointment($appointment);
                $this->appointment_repository->cancel($data['cancellation_reason']);
            }

            return response()->json(['message' => 'Appointment cancelled successfully'], 200);
        } catch (PaymentMethodNotAvailableException $e) {
            return response()->json(['message' => 'No payment method available'], 402);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    /**
     * Update the appointment check-in
     *
     * @param UpdateAppointmentCheckInRequest $request
     * @param int $appointment_id
     *
     * @return JsonResponse
     */
    public function updateCheckIn(UpdateAppointmentCheckInRequest $request, int $appointment_id): JsonResponse
    {
        try {
            $appointment = Appointment::where('user_id', $request->user()->id)
                ->where('id', $appointment_id)
                ->where('cancel', false)
                ->first();

            if (!$appointment) {
                return response()->json(['message' => 'Pet appointment not found'], 404);
            }

            if ($appointment->start_at < time()) {
                return response()->json(['message' => 'Pet appointment has a passed date'], 409);
            }

            $check_in_questions = Appointment::find($appointment_id)->checkin_questions;
            if ($check_in_questions->count() > 0) {
                return response()->json(['message' => 'Appointment check-in already set'], 409);
            }

            $this->appointment_repository->setAppointment($appointment);
            $this->appointment_repository->updateCheckIn($request->input());

            return response()->json(['message' => 'Appointment check-in updated successfully'], 200);
        } catch (\Throwable $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Set the checked-in status
     *
     * @param Request $request
     * @param int $appointment_id
     * @param string $signature
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function checkIn(Request $request, int $appointment_id, string $signature)
    {
        try {
            $appointment = Appointment::find($appointment_id);

            if (!$appointment) {
                Log::error(
                    'Appointment checked in error, appointment not found, ' .
                    'appointment_id: ' . $appointment_id
                );

                return redirect(config('frontend.web.url') . '/appointments');
            }

            $server_signature = hash_hmac(
                'sha256',
                $appointment->id . $appointment->type_id . $appointment->status_id,
                $appointment->user->id . $appointment->user->email
            );

            if (!hash_equals($server_signature, (string) $signature)) {
                Log::info(
                    'Appointment checked in was not completed, the signature did not match, ' .
                    'appointment: ' . $appointment
                );

                return redirect(config('frontend.web.url') . '/appointments');
            }

            $this->appointment_repository->setAppointment($appointment);
            $this->appointment_repository->update([
                'pet_id'    => $appointment->pet_id,
                'status_id' => Config::get('ezyvet.appointment.status.checked_in')
            ]);

            $appointment->refresh();

            Log::info(
                'Appointment checked in successfully, ' .
                'appointment: ' . $appointment
            );

            return redirect(config('frontend.web.url') . '/appointments');

        } catch (\Throwable $e) {

            Log::error(
                'Appointment checked in error, ' .
                'appointment_id: ' . $appointment_id . ', ' .
                'error: ' . $e->getMessage()
            );

            return redirect(config('frontend.web.url') . '/appointments');
        }

    }
}
