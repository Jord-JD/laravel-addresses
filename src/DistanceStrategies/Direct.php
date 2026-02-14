<?php

namespace JordJD\LaravelAddresses\DistanceStrategies;

use JordJD\Distance\Distance;
use JordJD\Distance\Point;
use JordJD\Distance\Types\Haversine;
use JordJD\LaravelAddresses\Interfaces\DistanceStrategyInterface;
use JordJD\LaravelAddresses\Models\Address;
use JordJD\LaravelAddresses\Objects\Location;

class Direct implements DistanceStrategyInterface
{
    public function getDistance(Location $from, Location $to): float
    {
        return (new Distance())
            ->type(new Haversine())
            ->from($from->toPoint())
            ->to($to->toPoint())
            ->get();
    }
}