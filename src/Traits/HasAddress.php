<?php

namespace JordJD\LaravelAddresses\Traits;

use JordJD\LaravelAddresses\Support\AddressModel;

trait HasAddress
{
    public function address()
    {
        return $this->morphOne(AddressModel::className(), 'addressable');
    }
}
