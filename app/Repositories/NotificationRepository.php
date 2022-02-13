<?php


namespace App\Repositories;

use App\Exceptions\CouldNotListNotificationsException;
use App\Exceptions\CouldNotSaveNotificationException;
use App\Jobs\SendNotification;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class NotificationRepository
 * @package App\Repositories
 */
class NotificationRepository
{
    /**
     * @var Notification
     */
    protected $model;

    /**
     * NotificationRepository constructor.
     * @param Notification $item
     */
    public function __construct(Notification $item)
    {
        $this->model = $item;
    }

    /**
     * @param Notification $item
     */
    public function setModel(Notification $item)
    {
        $this->model = $item;
    }

    /**
     * @param int $user_id
     * @param $filters
     * @return \Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     * @throws CouldNotListNotificationsException
     */
    public function listByUser(int $user_id, $filters)
    {
        try {
            $query = Notification::query()
                ->where('user_id', $user_id)
                ->orderBy('created_at', 'DESC');

            if (isset($filters['limit'])) {
                $query->limit($filters['limit']);
            }

            if (isset($filters['offset'])) {
                $query->offset($filters['offset']);
            }

            return $query->get();
        } catch (\Throwable $e) {
            $message = 'List Notifications: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotListNotificationsException($message);
        }
    }

    /**
     * @throws CouldNotSaveNotificationException
     */
    public function markRead() : void
    {
        try {
            $this->model->read = 1;
            $this->model->save();
        } catch (\Throwable $e) {
            $message = 'Mark Notification as Read: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSaveNotificationException($message);
        }
    }


    /**
     * @param int $user_id
     * @param string $text
     * @param string $title
     * @param string $type
     * @param string $link
     * @throws CouldNotSaveNotificationException
     */
    public static function addNotification(int $user_id, string $text, string $title, string $type, string $link = null)
    {
        try {
            $item = new Notification();
            $item->user_id = $user_id;
            $item->text = $text;
            $item->type = $type;
            $item->link = $link;
            $item->save();

            $data = [
                'user_id' => $user_id,
                'title' => config('app.name'),
                'text' => $text,
                'type' => $type,
                'notification_id' => $item->id,
                'link' => $link
            ];

            //SendNotification::dispatch($data);
        } catch (\Throwable $e) {
            $message = 'Add Notification: ' . $e->getMessage();

            Log::error($message);

            throw new CouldNotSaveNotificationException($message);
        }
    }
}
