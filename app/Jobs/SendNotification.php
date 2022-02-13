<?php

namespace App\Jobs;

use App\Repositories\DeviceRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = $this->data;

        $messaging = (new Factory())->createMessaging();
        $deviceTokens = DeviceRepository::listByUser($data['user_id']);

        if ($deviceTokens) {
            $message = CloudMessage::new()
                ->withNotification(Notification::create($data['title'], $data['text']))
                ->withData([
                    'notification_id' => $data['notification_id'],
                    'link' => $data['link'],
                    'type' => $data['type']
                ]);

            $messaging->sendMulticast($message, $deviceTokens);
        }
    }
}
