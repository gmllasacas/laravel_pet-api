<?php


namespace App\Repositories;

use App\Exceptions\CouldNotGetDeviceException;
use App\Exceptions\CouldNotSaveDeviceException;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

/**
 * Class DeviceRepository
 * @package App\Repositories
 */
class DeviceRepository
{
    /**
     * @var Device
     */
    protected $model;

    /**
     * DeviceRepository constructor.
     * @param Device $item
     */
    public function __construct(Device $item)
    {
        $this->model = $item;
    }

    /**
     * @param Device $item
     */
    public function setModel(Device $item)
    {
        $this->model = $item;
    }

    /**
     * @param int $user_id
     * @param array $data
     * @return Device
     * @throws CouldNotSaveDeviceException
     */
    public function store(int $user_id, array $data)
    {
        try {
            $item = new Device();
            $item->fill($data);
            $item->user_id = $user_id;
            $item->save();

            return $item;
        } catch (\Throwable $e) {
            $message = 'Store Device: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSaveDeviceException($message);
        }
    }

    public static function listByUser(int $user_id) : array
    {
        try {
            $results = Device::query()
                ->where('user_id', $user_id)
                ->get();

            $data = [];
            foreach ($results as $result) {
                $data[] = $result->token;
            }

            return $data;
        } catch (\Throwable $e) {
            $message = 'Store Device: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotGetDeviceException($message);
        }
    }
}
