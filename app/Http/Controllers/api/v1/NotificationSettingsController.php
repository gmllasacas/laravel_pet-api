<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateNotificationSettingsRequest;
use App\Http\Resources\NotificationSettingsResource;
use App\Models\NotificationSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    /**
     * Return the notification settings for a specific user
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        return (
            new NotificationSettingsResource($request->user()->notification_settings)
        )->response()->setStatusCode(200);
    }

    /**
     * Update the notification settings for a specific user
     *
     * @param UpdateNotificationSettingsRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateNotificationSettingsRequest $request): JsonResponse
    {
        if ($notification_settings = $request->user()->notification_settings) {
            $notification_settings->appointments_email              = $request->appointments_email;
            $notification_settings->appointments_sms                = $request->appointments_sms;
            $notification_settings->appointments_push_notification  = $request->appointments_push_notification;
            $notification_settings->subscription_email              = $request->subscription_email;
            $notification_settings->subscription_sms                = $request->subscription_sms;
            $notification_settings->subscription_push_notification  = $request->subscription_push_notification;

            $notification_settings->save(['user_id' => $request->user()->id]);

        } else {
            NotificationSettings::create([
                'user_id'                           => $request->user()->id,
                'appointments_email'                => $request->appointments_email,
                'appointments_sms'                  => $request->appointments_sms,
                'appointments_push_notification'    => $request->appointments_push_notification,
                'subscription_email'                => $request->subscription_email,
                'subscription_sms'                  => $request->subscription_sms,
                'subscription_push_notification'    => $request->subscription_push_notification,
            ]);
        }

        return response()->json(['message' => "Notification settings updated successfully"], 200);
    }
}
