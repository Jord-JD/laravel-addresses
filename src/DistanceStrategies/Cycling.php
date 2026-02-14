<?php

namespace JordJD\LaravelAddresses\DistanceStrategies;

use JordJD\LaravelAddresses\Helpers\GoogleMaps;
use JordJD\LaravelAddresses\Interfaces\DistanceStrategyInterface;
use JordJD\LaravelAddresses\Objects\Location;

class Cycling implements DistanceStrategyInterface
{
    public function getDistance(Location $from, Location $to): float
    {
        return GoogleMaps::directionsDistance($from, $to, 'bicycling');
    }
}
