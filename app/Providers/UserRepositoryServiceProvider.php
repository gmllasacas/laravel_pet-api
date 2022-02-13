<?php

namespace App\Providers;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class UserRepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepository::class, function() {
            return new UserRepository(
                new User(),
                new EzyVetClient(new EzyVetToken())
            );
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
