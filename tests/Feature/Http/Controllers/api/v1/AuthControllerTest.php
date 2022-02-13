<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use http\Client\Response;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

/**
 * Class AuthControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/AuthControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class AuthControllerTest extends TestApi
{
    /**
     * Political party api endpoint
     */
    const ENDPOINT_AUTH = '/api/v1/auth';

    /**
     * @test
     *
     * @return void
     */
    public function login_error_wrong_credentials()
    {
        $response = $this->json('post', '/api/v1/auth/get_token', [
            'email' => 'wrong_email@mydomain.com',
            'password' => 'wrong_password',
        ]);

        $response->assertStatus(403);
        $response->assertJsonPath('message', 'Your email or password are incorrect.');
    }

    /**
     * @test
     *
     * @return void
     */
    public function login_error_empty_credentials()
    {
        $response = $this->json('post', '/api/v1/auth/get_token', []);

        $response->assertStatus(403);
        $response->assertJsonPath('message', 'Your email or password are incorrect.');
    }

    /**
     * @test
     *
     * @return void
     */
    public function register_a_new_user()
    {
        Http::fake([
            '*/oauth/access_token' => Http::response(['access_token' => 'access_token', 'expires_in' => 3600], 200),
            '*/contact*' => Http::response(['items' => [['contact' => ['id' => 10, 'code' => '1010', 'contact_detail_list' => []]]]], 200),
        ]);

        $new_user_data = [
            'first_name' => 'Test Name',
            'last_name' => 'Test Lastname',
            'email' => 'test@myadomain.com',
            'password' => 'Test123',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];

        $response = $this->json('POST', self::ENDPOINT_AUTH . '/register', $new_user_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Your account has been created.');
    }

    /**
     * @test
     *
     * @return void
     */
    public function register_fails_with_an_email_on_use()
    {
        $new_user_data = [
            'first_name' => 'Test Name',
            'last_name' => 'Test Lastname',
            'email' => 'admin@mydomain.com',
            'password' => '123456',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];

        $response = $this->json('POST', self::ENDPOINT_AUTH . '/register', $new_user_data);

        $response->assertStatus(422);
        $response->assertJsonStructure(['errors' => ['email']]);
    }
}
