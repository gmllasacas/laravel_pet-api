<?php

namespace App\Providers;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\Pet;
use App\Repositories\PetRepository;
use Illuminate\Support\ServiceProvider;

class PetRepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(PetRepository::class, function() {
            return new PetRepository(
                new Pet(),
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
