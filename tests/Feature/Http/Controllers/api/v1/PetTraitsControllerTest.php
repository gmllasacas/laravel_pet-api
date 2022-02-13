<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\PetSex;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class PetSexesControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/PetTraitsControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class PetTraitsControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * visit reason api endpoint
     */
    const ENDPOINT_PET_TRAITS = '/api/v1/pet-traits';

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_available_pet_traits()
    {
        $response = $this->json('GET', self::ENDPOINT_PET_TRAITS);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(8, count($response_data->new_people));
        $this->assertEquals(8, count($response_data->other_animals));
    }

}
