<?php

namespace JordJD\LaravelAddresses\Interfaces;

use JordJD\LaravelAddresses\Objects\Location;

interface DistanceStrategyInterface
{
    public function getDistance(Location $from, Location $to): float;
}