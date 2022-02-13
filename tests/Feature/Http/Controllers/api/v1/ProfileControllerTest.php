<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Class ProfileControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/ProfileControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class ProfileControllerTest extends TestApi
{
    /**
     * Political party api endpoint
     */
    const ENDPOINT_PROFILE = '/api/v1/user/profile';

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
            'address2' => 'Up',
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
    public function user_can_register_a_new_user()
    {
        $new_user_data = [
            'role' => 'admin',
            'first_name' => 'Test Name',
            'last_name' => 'Test Lastname',
            'email' => 'test@myadomain.com',
            'password' => 'Test123',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];

        $get_token_response = $this->createMock(\Illuminate\Http\Client\Response::class);
        $get_token_response->method('status')->willReturn(200);
        $get_token_response->method('body')->willReturn(json_encode([ 'access_token' => 'access_token', 'expires_in' => 3600]));

        $create_contact_response = $this->createMock(\Illuminate\Http\Client\Response::class);
        $create_contact_response->method('status')->willReturn(200);
        $create_contact_response->method('body')->willReturn(json_encode(['items' => [['contact' => ['id' => 10, 'code' => 1010, 'contact_detail_list' => [1]]]]]));

        $create_contact_pending_request = $this->createMock(PendingRequest::class);
        $create_contact_pending_request->method('post')->willReturn($create_contact_response);
        $create_contact_pending_request->method('withHeaders')->willReturn($create_contact_pending_request);

        Http::shouldReceive('post')->once()->andReturn($get_token_response);
        Http::shouldReceive('withToken')->once()->andReturn($create_contact_pending_request);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('POST', self::ENDPOINT_PROFILE, $new_user_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Account has been created.');
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_not_register_a_user_with_no_valid_role()
    {
        $new_user_data = [
            'role' => 'wrong-role',
            'first_name' => 'Test Name',
            'last_name' => 'Test Lastname',
            'email' => 'test@myadomain.com',
            'password' => '123456',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('POST', self::ENDPOINT_PROFILE, $new_user_data);

        $response->assertStatus(422);
        $response->assertJsonStructure(['errors' => ['role']]);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_not_register_a_user_with_an_email_on_use()
    {
        $new_user_data = [
            'role' => 'admin',
            'first_name' => 'Test Name',
            'last_name' => 'Test Lastname',
            'email' => 'admin@mydomain.com',
            'password' => '123456',
            'accepts_legal' => true,
            'accepts_sms' => true
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('POST', self::ENDPOINT_PROFILE, $new_user_data);

        $response->assertStatus(422);
        $response->assertJsonStructure(['errors' => ['email']]);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_profile_data()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('GET', self::ENDPOINT_PROFILE);

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $user_mock->id);
        $response->assertJsonPath('data.role', $user_mock->role);
        $response->assertJsonPath('data.image', $user_mock->image);
        $response->assertJsonPath('data.first_name', $user_mock->first_name);
        $response->assertJsonPath('data.last_name', $user_mock->last_name);
        $response->assertJsonPath('data.email', $user_mock->email);
        $response->assertJsonPath('data.phone_number', $user_mock->phone_number);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_update_a_profile_data()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $new_user_data = [
            'first_name' => 'Abel',
            'last_name' => 'Moreno',
            'image' => 'avatar.jpeg',
            'phone_number' => '7654321',
            'address' => 'Street 123',
            'address2' => 'down',
            'city' => 'Orlando',
            'state_code' => 'FL',
            'zip_code' => '1111112',
            'preferred_location' => 1
        ];

        $get_token_response = $this->createMock(\Illuminate\Http\Client\Response::class);
        $get_token_response->method('status')->willReturn(200);
        $get_token_response->method('body')->willReturn(json_encode([ 'access_token' => 'access_token', 'expires_in' => 3600]));

        $update_contact_response = $this->createMock(\Illuminate\Http\Client\Response::class);
        $update_contact_response->method('status')->willReturn(200);
        $update_contact_response->method('body')->willReturn(json_encode(['items' => [['contact' => ['id' => 10, 'code' => 1010]]]]));

        $update_contact_pending_request = $this->createMock(PendingRequest::class);
        $update_contact_pending_request->method('patch')->willReturn($update_contact_response);
        $update_contact_pending_request->method('withHeaders')->willReturn($update_contact_pending_request);

        //Http::shouldReceive('post')->once()->andReturn($get_token_response);
        //Http::shouldReceive('withToken')->once()->andReturn($update_contact_pending_request);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('PATCH', self::ENDPOINT_PROFILE, $new_user_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', 'Profile updated successfully');
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_cant_update_password_if_new_and_confirmation_dont_match()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $update_password_data = [
            'current_password'          => 'test123',
            'new_password'              => '123123',
            'new_password_confirmation' => '123'
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('POST', '/api/v1/user/update-password', $update_password_data);

        $response->assertStatus(422);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_cant_update_password_if_current_password_doesnt_match()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $update_password_data = [
            'current_password'          => 'test12',
            'new_password'              => 'Test123',
            'new_password_confirmation' => 'Test123'
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('POST', '/api/v1/user/update-password', $update_password_data);

        $response->assertStatus(403);
        $response->assertJsonPath('message', "Your current password is incorrect.");
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_update_password_successfully()
    {
        $user_mock = User::create($this->getNewUserMockData());

        $update_password_data = [
            'current_password'          => 'test123',
            'new_password'              => 'Test123',
            'new_password_confirmation' => 'Test123'
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getTesterToken())
            ->json('POST', '/api/v1/user/update-password', $update_password_data);

        $response->assertStatus(200);
        $response->assertJsonPath('message', "Password updated successfully");
    }
}
