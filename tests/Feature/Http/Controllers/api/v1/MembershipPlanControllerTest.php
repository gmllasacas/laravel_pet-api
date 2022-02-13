<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\PetSex;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class PetSexesControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/MembershipPlanControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class MembershipPlanControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * visit reason api endpoint
     */
    const ENDPOINT_MEMBERSHIP_PLAN = '/api/v1/membership-plan';

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_membership_plans()
    {
        $response = $this->json('GET', self::ENDPOINT_MEMBERSHIP_PLAN);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(3, count($response_data));
    }

}
