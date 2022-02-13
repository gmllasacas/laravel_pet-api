<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\PetSex;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class PetSexesControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/PetCalmingOptionsControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class PetCalmingOptionsControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * visit reason api endpoint
     */
    const ENDPOINT_PET_CALMING_OPTIONS = '/api/v1/pet-calming-options';

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_available_calming_options()
    {
        $response = $this->json('GET', self::ENDPOINT_PET_CALMING_OPTIONS);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(8, count($response_data));
    }

}
