<?php

namespace App\Providers;

use App\Classes\EzyVet\EzyVetClient;
use App\Classes\EzyVet\EzyVetToken;
use App\Models\Appointment;
use App\Repositories\AppointmentRepository;
use Illuminate\Support\ServiceProvider;

class AppointmentRepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AppointmentRepository::class, function() {
            return new AppointmentRepository(
                new Appointment(),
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
