<?php


namespace App\Classes\Appointments;

use App\Exceptions\CouldNotCreateTheAvailabilityGridException;
use App\Models\Location;

/**
 * Class AvailabilityGrid
 * @package App\Classes\Appointments
 */
class AvailabilityGrid
{
    /**
     * Date in unix timestamp
     *
     * @var int
     */
    private $min_date;

    /**
     * Date in unix timestamp
     *
     * @var int
     */
    private $max_date;

    /**
     * Default duration in seconds
     *
     * @var float|int
     */
    private $default_duration;

    /**
     * Array with current dates assigned
     *
     * The array of array has start_at and duration fields
     * [
     *    [
     *      'start_at' => value,
     *      'duration' => value
     *    ],
     *    [
     *      'start_at' => value,
     *      'duration' => value
     *    ],
     * ]
     *
     * @var array
     */
    private $current_dates;

    /**
     * @var string
     */
    private $timezone;

    /**
     * @var \Illuminate\Database\Eloquent\Collection
     */
    private $weekday;

    /**
     * @var \Illuminate\Database\Eloquent\Collection
     */
    private $open_hours_special_case;

    /**
     * Open hours by location in the specific day
     *
     * @var array
     */
    private $open_hours;

    private $is_closed;

    /**
     * Date grids for the specific frame of time
     *
     * @var array
     */
    private $grid = [];

    /**
     * AvailabilityGrid constructor.
     *
     * @param int $min_date
     * @param int $max_date
     * @param int $default_duration
     * @param array $current_dates
     * @param Location $location
     *
     * @throws CouldNotCreateTheAvailabilityGridException
     */
    public function __construct(
        int $min_date,
        int $max_date,
        int $default_duration,
        array $current_dates,
        Location $location
    )
    {
        try {
            $this->min_date = $min_date;
            $this->max_date = $max_date;
            $this->default_duration = $default_duration * 60;
            $this->current_dates = $current_dates;
            $this->timezone = $location->timezone;
            $this->open_hours = [];
            $this->is_closed = false;

            $dt = new \DateTime();
            $dt->setTimezone(new \DateTimeZone($this->timezone));
            $dt->setTimestamp($this->min_date);

            $this->weekday = $location->getWeekday($dt->format('D'));
            $this->open_hours_special_case = $location->getOpenHoursSpecialCase($dt->format('Y-m-d'));

            $this->initOpenHours();

            $this->createGrid();

        } catch (\Throwable $e) {
            throw new CouldNotCreateTheAvailabilityGridException(
                'Creating availability grid: error initializing availability grid, ' .
                'min_date: ' . $min_date . ', ' .
                'max_date: ' . $max_date . ', ' .
                'default_duration: ' . $default_duration . ', ' .
                'current_dates: ' . $current_dates. ', ' .
                'error: ' . $e->getMessage()
            );
        }
    }

    /**
     * Return the grid with the appointment slots, empties or took.
     *
     * @return array
     */
    public function getGrid(): array
    {
        return $this->grid;
    }

    /**
     * Initialize open hours
     *
     * This is initialized according the weekdays and special cases
     * open hours settings by location.
     *
     * @return void
     */
    public function initOpenHours(): void
    {
        $dt = new \DateTime();
        $dt->setTimezone(new \DateTimeZone($this->timezone));
        $dt->setTimestamp($this->min_date);

        foreach ($this->open_hours_special_case as $shift) {
            if ($shift->closed) {
                $this->is_closed = true;
                $this->open_hours = [];

                break;
            }

            $hours = explode('-', $shift['open_hours']);

            if (count($hours) == 2) {
                $this->open_hours[] = [
                    'from' => strtotime($dt->format('Y-m-d') . ' ' . $hours[0] . ':00 ' . $this->timezone),
                    'to' => strtotime($dt->format('Y-m-d') . ' ' . $hours[1] . ':00 ' . $this->timezone),
                ];
            }
        }

        if (!$this->is_closed && count($this->open_hours) == 0) {
            foreach ($this->weekday as $shift) {
                $hours = explode('-', $shift['open_hours']);

                if (count($hours) == 2) {
                    $this->open_hours[] = [
                        'from' => strtotime($dt->format('Y-m-d') . ' ' . $hours[0] . ':00 ' . $this->timezone),
                        'to' => strtotime($dt->format('Y-m-d') . ' ' . $hours[1] . ':00 ' . $this->timezone),
                    ];
                }
            }
        }

        $this->is_closed = count($this->open_hours) == 0;
    }

    /**
     * Set values to the grid according dates and appointment duration
     *
     * @return void
     */
    private function createGrid(): void
    {
        if (!$this->is_closed) {
            $item_date = $this->min_date;

            while ($item_date < $this->max_date) {

                if ($this->checkOpenHour($item_date, $item_date + $this->default_duration)) {
                    $dt = new \DateTime();
                    $dt->setTimezone(new \DateTimeZone($this->timezone));
                    $dt->setTimestamp($item_date);

                    $this->grid[] = [
                        'date_unix_timestamp' => $item_date,
                        'date_time' => $dt->format('Y-m-d H:i:s'),
                        'duration' => $this->default_duration / 60,
                        'available' => $this->getAvailability($item_date, $this->default_duration)
                    ];
                }

                $item_date += (15 * 60);
            }
        }
    }

    /**
     * Check if an specific slot in the grid is available.
     *
     * @param int $date
     * @param int $duration
     *
     * @return bool
     */
    private function getAvailability(int $date, int $duration): bool
    {
        if ($date < time()) {
            return false;
        }

        foreach ($this->current_dates as $item_used) {

            if ($date == $item_used['start_at']) {
                return false;
            }

        }

        return true;
    }

    /**
     * Check is a specific hour is a valid hour
     *
     * It checks a start hour and an end hour in unix timestamp int
     * compare the hours with the available hours by day.
     *
     * @param int $start_hour
     * @param int $end_hour
     *
     * @return bool
     */
    public function checkOpenHour(int $start_hour, int $end_hour): bool
    {
        foreach ($this->open_hours as $open_hour) {

            if ($start_hour >= $open_hour['from'] && $end_hour<= $open_hour['to']) {
                return true;
            }

        }

        return false;
    }
}
