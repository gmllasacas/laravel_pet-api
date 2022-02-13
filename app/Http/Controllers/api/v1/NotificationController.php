<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddDeviceRequest;
use App\Http\Requests\ListNotificationsRequest;
use App\Http\Resources\MedicationCollection;
use App\Http\Resources\MedicationResource;
use App\Http\Resources\NotificationCollection;
use App\Models\Device;
use App\Models\Notification;
use App\Repositories\DeviceRepository;
use App\Repositories\MedicationRepository;
use App\Repositories\NotificationRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class NotificationController
 * @package App\Http\Controllers\api\v1
 */
class NotificationController extends Controller
{
    /**
     * @var NotificationRepository
     */
    protected $notification_repository;

    /**
     * @var DeviceRepository
     */
    protected $device_repository;


    /**
     * NotificationController constructor.
     * @param NotificationRepository $notification_repository
     * @param DeviceRepository $device_repository
     */
    public function __construct(NotificationRepository $notification_repository, DeviceRepository $device_repository)
    {
        $this->notification_repository = $notification_repository;
        $this->device_repository = $device_repository;
    }

    /**
     * List notifications for user, latest first
     *
     * @param ListNotificationsRequest $request
     * @return JsonResponse
     * @throws \App\Exceptions\CouldNotListNotificationsException
     */
    public function index(ListNotificationsRequest $request): JsonResponse
    {
        $items = $this->notification_repository->listByUser($request->user()->id, $request->input());
        return (new NotificationCollection($items))->response()->setStatusCode(200);
    }

    /**
     * Mark notification as read
     *
     * @param Request $request
     * @param int $notification_id
     * @return JsonResponse
     * @throws \App\Exceptions\CouldNotSaveNotificationException
     */
    public function read(Request $request, int $notification_id): JsonResponse
    {
        $item = Notification::query()->where('id', $notification_id)->where('user_id', $request->user()->id)->first();

        if (!$item) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        $this->notification_repository->setModel($item);
        $this->notification_repository->markRead();

        return response()->json(['message' => 'Notification read successfully'], 200);
    }

    /**
     * Store new device for sending notifications
     *
     * @param AddDeviceRequest $request
     * @return JsonResponse
     * @throws \App\Exceptions\CouldNotSaveDeviceException
     */
    public function addDevice(AddDeviceRequest $request): JsonResponse
    {
        $device = Device::query()->where('token', $request->input('token'))->first();

        if ($device) {
            return response()->json(['message' => 'This device already exists'], 400);
        }

        $this->device_repository->store($request->user()->id, $request->input());

        return response()->json(['message' => 'Device for notification created successfully'], 200);
    }

    /**
     * Delete user device
     *
     * @param Request $request
     * @param string $device_token
     * @return JsonResponse
     * @throws \Exception
     */
    public function deleteDevice(Request $request, string $device_token): JsonResponse
    {
        $device = Device::query()->where('user_id', $request->user()->id)->where('token', $device_token)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $device->delete();

        return response()->json(['message' => 'Device deleted successfully'], 200);
    }
}
