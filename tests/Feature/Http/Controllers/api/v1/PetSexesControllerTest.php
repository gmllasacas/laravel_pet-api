<?php

namespace Tests\Feature\Http\Controllers\api\v1;

use App\Models\PetSex;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class PetSexesControllerTest
 *
 * Run these specific tests
 * php artisan test tests/Feature/Http/Controllers/api/v1/PetSexesControllerTest.php
 *
 * @package Tests\Feature\Http\Controllers\api\v1
 */
class PetSexesControllerTest extends TestApi
{
    use RefreshDatabase;

    /**
     * visit reason api endpoint
     */
    const ENDPOINT_PET_SEXES = '/api/v1/pet-sexes';

    /**
     * @test
     *
     * @return void
     */
    public function user_can_get_a_all_available_pet_sexes()
    {
        PetSex::create(['id' => 1, 'name' => 'Male', 'abbreviation' => 'M', 'is_desexed' => 0]);
        PetSex::create(['id' => 2, 'name' => 'Female', 'abbreviation' => 'F', 'is_desexed' => 0]);
        PetSex::create(['id' => 3, 'name' => 'Unknown', 'abbreviation' => 'UK', 'is_desexed' => 1]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->getToken())
            ->json('GET', self::ENDPOINT_PET_SEXES);

        $response_data = json_decode($response->getContent())->data;

        $response->assertStatus(200);
        $this->assertEquals(3, count($response_data));
    }

}
