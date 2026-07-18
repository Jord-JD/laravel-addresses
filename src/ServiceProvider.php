<?php

namespace JordJD\LaravelAddresses;

use JordJD\LaravelAddresses\Observers\AddressObserver;
use JordJD\LaravelAddresses\Support\AddressModel;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__.'/config/addresses.php' => config_path('addresses.php'),
        ]);

        $this->mergeConfigFrom(
            __DIR__.'/config/addresses.php', 'addresses'
        );

        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        $addressModel = AddressModel::className();
        $addressModel::observe(AddressObserver::class);
    }
}
