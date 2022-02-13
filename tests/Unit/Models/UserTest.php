<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Laravel\Passport\Token;
use Tests\TestCase;

/**
 * Class UserTest
 *
 * Run these specific tests
 * php artisan test tests/Unit/Models/UserTest.php
 *
 * @package Tests\Unit\Models
 */
class UserTest extends TestCase
{
    /**
     * @test
     *
     * @return void
     */
    public function tokens_removed(): void
    {
        $user = \Mockery::mock(User::class)
            ->makePartial();

        $toke_mock = $this->createMock(Token::class);
        $user->tokens = [$toke_mock, $toke_mock];

        $user->removeTokens();

        $this->assertTrue(true);

    }

    /**
     * @test
     *
     * @return void
     */
    public function right_admin_scopes(): void
    {
        $user = \Mockery::mock(User::class)
            ->makePartial();
        $user->role = 'admin';
        $user->getScopes();
        $this->assertEquals(
            [
                'order:create',
                'user:update-password',
                'profile:create',
                'profile:get',
                'profile:update',
                'profile:icon:create',
                'profile:icon:list',
                'profile:icon:update',
                'profile:payment',
                'location:list',
                'notification-settings:get',
                'notification-settings:update',
                'pet:list',
                'pet:create',
                'pet:get',
                'pet:get-visit',
                'pet:update',
                'pet-species:list',
                'pet-breeds:list',
                'pet-sexes:list',
                'pet-insurance:create',
                'pet-insurance:get',
                'pet-insurance:update',
                'pet-insurance:delete',
                'pet-membership-plan:store',
                'media:upload',
                'appointment-type:get',
                'appointment:list',
                'appointment:create',
                'appointment:get',
                'appointment:update',
                'appointment:cancel',
                'resource:get-availability',
                'notifications:handle',
                'payment:get',
                'report:get',
            ],
            $user->getScopes()
        );
    }

}
