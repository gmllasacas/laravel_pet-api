<?php

namespace App\Providers;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\AppointmentResource;
use App\Models\Pet;
use App\Repositories\AppointmentResourceRepository;
use App\Repositories\PetRepository;
use Illuminate\Support\ServiceProvider;

class AppointmentResourceRepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AppointmentResourceRepository::class, function() {
            return new AppointmentResourceRepository(
                new AppointmentResource()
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
