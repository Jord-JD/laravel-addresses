<?php

namespace JordJD\LaravelAddresses\Traits;

use JordJD\LaravelAddresses\Models\Address;

trait HasAddresses
{
    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }
}