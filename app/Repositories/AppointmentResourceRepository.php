<?php


namespace App\Repositories;


use App\Classes\Appointments\AvailabilityGrid;
use App\Models\Appointment;
use App\Models\AppointmentResource;
use App\Models\AppointmentType;
use App\Models\Location;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppointmentResourceRepository
{
    /**
     * @var AppointmentResource
     */
    protected $model;

    /**
     * AppointmentResourceRepository constructor.
     *
     * @param AppointmentResource $resource
     */
    public function __construct(AppointmentResource $resource)
    {
        $this->model = $resource;
    }

    /**
     * Return the availability grid
     *
     * The grid is calculated according to the resource, appointment type,
     * and the specific date.
     *
     * @param Location $location
     * @param int $type_id
     * @param string $date
     *
     * @return array
     */
    public function getAvailability(Location $location, int $type_id, string $date): array
    {
        try {
            $min_date = strtotime($date . ' 00:00:00 ' . $location->timezone);
            $max_date = strtotime($date . ' 23:59:59 ' . $location->timezone);

            $default_duration = (AppointmentType::find($type_id))->default_duration;

            $slot_duration = 15*60;
            $time_slots = range($min_date, ($max_date - $default_duration*60), 15*60);

            $appointments = [];

            foreach ($time_slots as $time_slot) {
                $appointments_by_slot = DB::select(DB::raw("
                    SELECT slot_start_at as start_at, slot_duration as duration, total
                    FROM (
                        SELECT $time_slot as slot_start_at, $slot_duration as slot_duration, COUNT(*) as total
                        FROM appointments
                        WHERE cancel = 0
                        AND (
                            (start_at < " . ($time_slot + $slot_duration) . " AND start_at + duration >= " . ($time_slot + $slot_duration) . ")
                            OR (start_at <= $time_slot AND start_at + duration > $time_slot)
                        )
                        GROUP BY slot_start_at, slot_duration
                    ) AS A
                    WHERE A.total >= (
                        SELECT COUNT(*)
                        FROM veterinarians
                        WHERE active = 1
                        AND id > 1
                        AND resource_id IS NOT NULL
                    )
                "));

                $appointments = array_merge($appointments, json_decode(json_encode($appointments_by_slot),true));
            }

            $current_appointments = $appointments ?? [];

            $availability_grid = new AvailabilityGrid($min_date, $max_date, $default_duration, $current_appointments, $location);

            Log::info(
                'Getting availability: Availability got successfully, ' .
                'type_id: ' . $type_id . ', ' .
                'date: ' . $date
            );

            return $availability_grid->getGrid();

        } catch (\Throwable $e) {
            Log::error(
                'Getting availability: Error getting availability, ' .
                'type_id: ' . $type_id . ', ' .
                'date: ' . $date . ', ' .
                'error: ' . $e->getMessage()
            );
        }
    }

    /**
     * Return the availability grid
     *
     * The grid is calculated according to the resource, appointment type,
     * and the specific date.
     *
     * @param int $resource_id
     * @param int $type_id
     * @param string $date
     *
     * @return array
     */
    public function getAvailabilityByResource(int $resource_id, int $type_id, string $date): array
    {
        try {
            $min_date = strtotime($date);
            $max_date = strtotime($date . ' 23:59:59');

            $default_duration = (AppointmentType::find($type_id))->default_duration;

            $appointments = Appointment::select('start_at', 'duration')
                ->where('resource_id', $resource_id)
                ->where('start_at', '>=', $min_date)
                ->where('start_at', '<=', $max_date)
                ->where('cancel', false)
                ->get();

            $current_appointments = $appointments ? $appointments->toArray() : [];

            $availability_grid = new AvailabilityGrid($min_date, $max_date, $default_duration, $current_appointments);

            Log::info(
                'Getting availability: Availability got successfully, ' .
                'resource_id: ' . $resource_id . ', ' .
                'type_id: ' . $type_id . ', ' .
                'date: ' . $date
            );

            return $availability_grid->getGrid();

        } catch (\Throwable $e) {
            Log::error(
                'Getting availability: Error getting availability, ' .
                'resource_id: ' . $resource_id . ', ' .
                'type_id: ' . $type_id . ', ' .
                'date: ' . $date . ', ' .
                'error: ' . $e->getMessage()
            );
        }
    }
}
