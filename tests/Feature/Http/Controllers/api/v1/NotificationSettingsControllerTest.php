<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\NotificationSettings;
use App\Models\User;

/**
 * Class NotificationSettingsControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/NotificationSettingsControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class NotificationSettingsControllerTest extends TestApi
{
    /**
     * Political party api endpoint
     */
    const ENDPOINT_USER_NOTIFICATION_SETTINGS = '/api/v1/user/notification-settings';

    /**
     * Return mock data for a new user creation
     *
     * @return array
     */
    private function getNewUserMockData(): array
    {
        return [
            'role' => 'pet_parent',
            'image' => 'image',
            'first_name' => 'Tester',
            'last_name' => 'Hoy Digo',
            'email' => 'tester@email.com',
            'phone_number' => '1234567',
            'address' => 'Street 1',
            'apartment' => 'Up',
            'city' => 'Miami',
            'state_code' => 'FL',
            'zip_code' => '11111111',
            'password' => '$2y$10$HyCRB3BFS/VRXeQb2kZwFO6aImnSTcXO1EtUnOAr7LDYKGWI63sp.',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];
    }

    /**
     * Get token for tester user in this test
     *
     * @return string
     */
    protected function getTesterToken(): string
    {
        $response = $this->json('post', '/api/v1/auth/get_token', [
            'email' => 'tester@email.com',
            'password' => 'test123',
        ]);

        $response_content = json_decode($response->getContent());

        return $response_content->access_token;
    }

    /**
     * @test
     *
     * @return void
     */
    public function a_new_user_can_get_null_values_in_his_notification_settings_data()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('GET', self::ENDPOINT_USER_NOTIFICATION_SETTINGS);

        $response->assertStatus(200);
        $response->assertJsonPath('data.appointments_email', null);
        $response->assertJsonPath('data.appointments_sms', null);
        $response->assertJsonPath('data.appointments_push_notification', null);
        $response->assertJsonPath('data.subscription_email', null);
        $response->assertJsonPath('data.subscription_sms', null);
        $response->assertJsonPath('data.subscription_push_notification', null);
    }

    /**
     * @test
     *
     * @return void
     */
    public function a_new_user_can_update_his_notification_settings_data()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $notification_settings_data = [
            'appointments_email' => 1,
            'appointments_sms' => 0,
            'appointments_push_notification' => 0,
            'subscription_email' => 0,
            'subscription_sms' => 1,
            'subscription_push_notification' => 0,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('PATCH', self::ENDPOINT_USER_NOTIFICATION_SETTINGS, $notification_settings_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Notification settings updated successfully');
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_update_his_notification_settings_data()
    {
        User::create($this->getNewUserMockData());

        $notification_settings_data = [
            'user_id' => 2,
            'appointments_email' => 1,
            'appointments_sms' => 0,
            'appointments_push_notification' => 0,
            'subscription_email' => 0,
            'subscription_sms' => 1,
            'subscription_push_notification' => 0,
        ];
        NotificationSettings::create($notification_settings_data);

        $new_notification_settings_data = [
            'appointments_email' => 0,
            'appointments_sms' => 1,
            'appointments_push_notification' => 1,
            'subscription_email' => 1,
            'subscription_sms' => 0,
            'subscription_push_notification' => 1,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('PATCH', self::ENDPOINT_USER_NOTIFICATION_SETTINGS, $new_notification_settings_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Notification settings updated successfully');
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_his_notification_settings_data()
    {
        User::create($this->getNewUserMockData());

        $notification_settings_data = [
            'user_id' => 2,
            'appointments_email' => 1,
            'appointments_sms' => 0,
            'subscription_email' => 0,
            'subscription_sms' => 1,
        ];
        NotificationSettings::create($notification_settings_data);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('GET', self::ENDPOINT_USER_NOTIFICATION_SETTINGS);

        $response->assertStatus(200);
        $response->assertJsonPath('data.appointments_email', $notification_settings_data['appointments_email']);
        $response->assertJsonPath('data.appointments_sms', $notification_settings_data['appointments_sms']);
        $response->assertJsonPath('data.subscription_email', $notification_settings_data['subscription_email']);
        $response->assertJsonPath('data.subscription_sms', $notification_settings_data['subscription_sms']);
    }
}
