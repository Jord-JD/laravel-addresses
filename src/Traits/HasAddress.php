<?php

namespace JordJD\LaravelAddresses\Traits;

use JordJD\LaravelAddresses\Models\Address;

trait HasAddress
{
    public function address()
    {
        return $this->morphOne(Address::class, 'addressable');
    }
}