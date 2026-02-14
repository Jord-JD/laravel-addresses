<?php

namespace JordJD\LaravelAddresses\Observers;

use JordJD\LaravelAddresses\Models\Address;

class AddressObserver
{
    public function saving(Address $address)
    {
        $address->validate();
        $address->geocode();
    }
}