<?php

namespace JordJD\LaravelAddresses\Support;

use InvalidArgumentException;
use JordJD\LaravelAddresses\Models\Address;

class AddressModel
{
    public static function className(): string
    {
        $model = config('addresses.model', Address::class);

        if (!is_string($model) || !is_a($model, Address::class, true)) {
            throw new InvalidArgumentException(
                'The addresses.model configuration value must be an Address model class.'
            );
        }

        return $model;
    }
}
