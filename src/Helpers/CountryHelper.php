<?php


namespace JordJD\LaravelAddresses\Helpers;


use JordJD\Countries\Countries;
use JordJD\Countries\Country;

abstract class CountryHelper
{
    static $countriesByCode = [];

    static function getByIsoCode($countryCode): ?Country
    {
        if (array_key_exists($countryCode, self::$countriesByCode)) {
            return self::$countriesByCode[$countryCode];
        }

        $country = (new Countries())->getByIsoCode($countryCode);

        self::$countriesByCode[$countryCode] = $country;

        return $country;
    }
}
