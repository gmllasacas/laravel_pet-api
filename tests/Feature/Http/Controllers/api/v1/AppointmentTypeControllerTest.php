<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\AppointmentType;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class AppointmentTypeControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/AppointmentTypeControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class AppointmentTypeControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * visit reason api endpoint
     */
    const ENDPOINT_VISIT_REASON = '/api/v1/appointment-type';

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_visit_reasons()
    {
        AppointmentType::create(['name' => 'Reason 1', 'default_duration' => 30, 'active' => true]);
        AppointmentType::create(['name' => 'Reason 2', 'default_duration' => 30, 'active' => true]);
        AppointmentType::create(['name' => 'Reason 3', 'default_duration' => 30, 'active' => true]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_VISIT_REASON);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(3, count($response_data));
    }

}
