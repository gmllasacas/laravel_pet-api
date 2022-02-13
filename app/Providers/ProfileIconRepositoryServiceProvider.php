<?php

namespace App\Providers;

use App\Models\ProfileIcon;
use App\Repositories\ProfileIconRepository;
use Illuminate\Support\ServiceProvider;

class ProfileIconRepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ProfileIconRepository::class, function() {
            return new ProfileIconRepository(
                new ProfileIcon()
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
