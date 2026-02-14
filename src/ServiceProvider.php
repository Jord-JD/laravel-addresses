<?php

namespace JordJD\LaravelAddresses;

use JordJD\LaravelAddresses\Models\Address;
use JordJD\LaravelAddresses\Observers\AddressObserver;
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

        Address::observe(AddressObserver::class);
    }
}