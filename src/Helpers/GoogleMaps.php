<?php

namespace JordJD\LaravelAddresses\Helpers;

use Exception;
use GuzzleHttp\Client;
use JordJD\LaravelAddresses\Objects\Location;

abstract class GoogleMaps
{
    private const DIRECTIONS_URL = 'https://maps.googleapis.com/maps/api/directions/json';

    /**
     * Returns the route distance (in meters) between two locations.
     */
    public static function directionsDistance(Location $from, Location $to, string $travelMode): float
    {
        $apiKey = config('addresses.geocoding.google-maps.api-key');

        if (!$apiKey) {
            throw new Exception('No Google Maps API key specified.');
        }

        $response = (new Client(['timeout' => 10]))->request('GET', self::DIRECTIONS_URL, [
            'query' => [
                'origin' => (string) $from,
                'destination' => (string) $to,
                'mode' => $travelMode,
                'key' => $apiKey,
            ],
        ]);

        $results = json_decode((string) $response->getBody(), true);

        if (!$results || !is_array($results)) {
            throw new Exception('Unable to parse response from Google Maps API.');
        }

        if (!empty($results['error_message'])) {
            throw new Exception('Error from Google Maps API: '.$results['error_message']);
        }

        if (($results['status'] ?? null) !== 'OK') {
            throw new Exception('Error from Google Maps API: '.($results['status'] ?? 'UNKNOWN'));
        }

        if (empty($results['routes'][0]['legs'])) {
            throw new Exception('No route returned from Google Maps API.');
        }

        $distance = 0.0;
        foreach ($results['routes'][0]['legs'] as $leg) {
            foreach (($leg['steps'] ?? []) as $step) {
                $distance += (float) ($step['distance']['value'] ?? 0);
            }
        }

        return $distance;
    }
}
