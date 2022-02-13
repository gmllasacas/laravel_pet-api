<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use Database\Seeders\LocationsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class LocationsControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/LocationsControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class LocationsControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * Political party api endpoint
     */
    const ENDPOINT_LOCATION = '/api/v1/location';

    /**
     * Load some fake locations
     */
    public function setUp(): void
    {
        parent::setUp();

//        $this->seed(LocationsSeeder::class);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_locations()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_LOCATION);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(1, count($response_data));
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_filter_location_by_name()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_LOCATION . '?name=Carmel Valley');

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals('Carmel Valley - Pacific Highlands Ranch', $response_data[0]->name);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_filter_location_by_city()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_LOCATION . '?city=Diego');

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(1, count($response_data));
        $this->assertEquals('San Diego', $response_data[0]->city);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_can_filter_location_by_city_and_q_search()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_LOCATION . '?q=5980&city=Diego');

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(1, count($response_data));
        $this->assertEquals('5980 Village Way B104', $response_data[0]->primary_address);
        $this->assertEquals('San Diego', $response_data[0]->city);
    }

    /**
     * @test
     *
     * @return void
     */
    public function user_get_error_not_available_filter()
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_LOCATION . '?wrong_filter=Filter');

        $response->assertStatus(400);
        $response->assertJsonPath('message', "wrong_filter is not an available filter");
    }

}
