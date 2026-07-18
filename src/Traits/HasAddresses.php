<?php

namespace JordJD\LaravelAddresses\Traits;

use JordJD\LaravelAddresses\Support\AddressModel;

trait HasAddresses
{
    public function addresses()
    {
        return $this->morphMany(AddressModel::className(), 'addressable');
    }
}
